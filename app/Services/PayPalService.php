<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class PayPalService
{
    private string $clientId;
    private string $clientSecret;
    private string $baseUrl;
    private string $mode;

    public function __construct()
    {
        $this->mode         = config('paypal.mode', 'sandbox');
        $this->clientId     = config("paypal.{$this->mode}.client_id");
        $this->clientSecret = config("paypal.{$this->mode}.client_secret");
        $this->baseUrl      = $this->mode === 'live'
            ? 'https://api-m.paypal.com'
            : 'https://api-m.sandbox.paypal.com';
    }

    /**
     * Get OAuth2 access token (cached for 8 hours).
     */
    public function getAccessToken(): string
    {
        return Cache::remember('paypal_access_token_' . $this->mode, 28700, function () {
            $response = Http::withBasicAuth($this->clientId, $this->clientSecret)
                ->asForm()
                ->post("{$this->baseUrl}/v1/oauth2/token", [
                    'grant_type' => 'client_credentials',
                ]);

            if (!$response->successful()) {
                throw new \Exception('Failed to get PayPal access token: ' . $response->body());
            }

            return $response->json('access_token');
        });
    }

    /**
     * Create a PayPal order.
     * UID is embedded in custom_id so we can map it on capture/webhook.
     */
    public function createOrder(string $uid, float $amount, string $currency = 'USD', ?string $message = null, ?string $reward = null): array
    {
        $token = $this->getAccessToken();

        $itemName = $reward ?: 'thank you perk';
        $formattedAmount = number_format($amount, 2, '.', '');

        $response = Http::withToken($token)
            ->post("{$this->baseUrl}/v2/checkout/orders", [
                'intent' => 'CAPTURE',
                'purchase_units' => [[
                    'custom_id'   => $uid,
                    'description' => "Tip / Donation — {$itemName} — UID: {$uid}" . ($message ? " | {$message}" : ''),
                    'amount'      => [
                        'currency_code' => $currency,
                        'value'         => $formattedAmount,
                        'breakdown'     => [
                            'item_total' => [
                                'currency_code' => $currency,
                                'value'         => $formattedAmount,
                            ],
                        ],
                    ],
                    'items' => [[
                        'name'        => ucwords($itemName),
                        'description' => "Voluntary tip — no guarantee of in-game delivery",
                        'quantity'    => '1',
                        'unit_amount' => [
                            'currency_code' => $currency,
                            'value'         => $formattedAmount,
                        ],
                        'category'    => 'DIGITAL_GOODS',
                    ]],
                ]],
                'application_context' => [
                    'brand_name'          => config('app.name'),
                    'shipping_preference' => 'NO_SHIPPING',
                    'landing_page'        => 'BILLING',
                    'user_action'         => 'PAY_NOW',
                    'return_url'          => route('home'),
                    'cancel_url'          => route('home'),
                ],
            ]);

        if (!$response->successful()) {
            Log::error('PayPal createOrder failed', ['body' => $response->body()]);
            throw new \Exception('Failed to create PayPal order: ' . $response->body());
        }

        return $response->json();
    }

    /**
     * Capture an approved PayPal order.
     */
    public function captureOrder(string $orderId): array
    {
        $token = $this->getAccessToken();

        $response = Http::withToken($token)
            ->asJson()
            ->withBody('', 'application/json')
            ->post("{$this->baseUrl}/v2/checkout/orders/{$orderId}/capture");

        if (!$response->successful()) {
            Log::error('PayPal captureOrder failed', ['order_id' => $orderId, 'body' => $response->body()]);
            throw new \Exception('Failed to capture PayPal order: ' . $response->body());
        }

        return $response->json();
    }

    /**
     * Get order details.
     */
    public function getOrder(string $orderId): array
    {
        $token = $this->getAccessToken();

        $response = Http::withToken($token)
            ->get("{$this->baseUrl}/v2/checkout/orders/{$orderId}");

        return $response->json();
    }

    /**
     * Verify PayPal webhook signature.
     */
    public function verifyWebhook(array $headers, string $body): bool
    {
        $token = $this->getAccessToken();

        $response = Http::withToken($token)
            ->post("{$this->baseUrl}/v1/notifications/verify-webhook-signature", [
                'auth_algo'         => $headers['paypal-auth-algo'] ?? '',
                'cert_url'          => $headers['paypal-cert-url'] ?? '',
                'transmission_id'   => $headers['paypal-transmission-id'] ?? '',
                'transmission_sig'  => $headers['paypal-transmission-sig'] ?? '',
                'transmission_time' => $headers['paypal-transmission-time'] ?? '',
                'webhook_id'        => config('paypal.webhook_id'),
                'webhook_event'     => json_decode($body, true),
            ]);

        return $response->json('verification_status') === 'SUCCESS';
    }

    public function getClientId(): string
    {
        return $this->clientId;
    }

    public function getMode(): string
    {
        return $this->mode;
    }
}
