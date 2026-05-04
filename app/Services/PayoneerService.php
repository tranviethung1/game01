<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PayoneerService
{
    private string $merchantCode;
    private string $apiToken;
    private string $baseUrl;
    private string $mode;

    public function __construct()
    {
        $this->mode         = config('payoneer.mode', 'sandbox');
        $this->merchantCode = config("payoneer.{$this->mode}.merchant_code");
        $this->apiToken     = config("payoneer.{$this->mode}.api_token");
        $this->baseUrl      = $this->mode === 'live'
            ? 'https://api.payoneer.com/v1/checkouts'
            : 'https://api.sandbox.oscato.com/api';
    }

    /**
     * Create a Payoneer Checkout LIST session.
     * Returns the redirect URL for the hosted payment page.
     */
    public function createPayment(string $uid, float $amount, string $currency = 'USD', ?string $message = null, ?string $reward = null): array
    {
        $transactionId = 'DON-' . $uid . '-' . time();
        $itemName      = $reward ?: 'thank you perk';

        $payload = [
            'transactionId' => $transactionId,
            'country'       => 'US',
            'integration'   => 'HOSTED',
            'payment'       => [
                'amount'   => number_format($amount, 2, '.', ''),
                'currency' => $currency,
                'reference' => "Donation — {$itemName} — UID: {$uid}" . ($message ? " | {$message}" : ''),
            ],
            'style'    => [
                'language' => 'en',
            ],
            'callback' => [
                'returnUrl'       => route('payoneer.return', ['transaction_id' => $transactionId]),
                'cancelUrl'       => route('payoneer.cancel', ['transaction_id' => $transactionId]),
                'notificationUrl' => route('payoneer.webhook'),
            ],
        ];

        $response = Http::withBasicAuth($this->merchantCode, $this->apiToken)
            ->post("{$this->baseUrl}/lists", $payload);

        if (!$response->successful()) {
            Log::error('Payoneer createPayment failed', [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);
            throw new \Exception('Failed to create Payoneer payment: ' . $response->body());
        }

        $data = $response->json();

        $redirectUrl = collect($data['links'] ?? [])
            ->firstWhere('rel', 'redirect')['href'] ?? null;

        if (!$redirectUrl) {
            Log::error('Payoneer: no redirect link in response', ['data' => $data]);
            throw new \Exception('Payoneer response missing redirect URL.');
        }

        return [
            'list_id'        => $data['listId'] ?? $transactionId,
            'transaction_id' => $transactionId,
            'redirect_url'   => $redirectUrl,
        ];
    }

    /**
     * Fetch payment status from Payoneer.
     */
    public function getPaymentStatus(string $listId): array
    {
        $response = Http::withBasicAuth($this->merchantCode, $this->apiToken)
            ->get("{$this->baseUrl}/lists/{$listId}");

        if (!$response->successful()) {
            Log::error('Payoneer getPaymentStatus failed', [
                'list_id' => $listId,
                'body'    => $response->body(),
            ]);
            throw new \Exception('Failed to get Payoneer payment status.');
        }

        return $response->json();
    }

    /**
     * Verify webhook notification authenticity via shared secret.
     */
    public function verifyWebhook(string $signature, string $body): bool
    {
        $secret = config('payoneer.webhook_secret');
        if (!$secret) {
            return true;
        }

        $computed = hash_hmac('sha256', $body, $secret);

        return hash_equals($computed, $signature);
    }

    public function getMode(): string
    {
        return $this->mode;
    }
}
