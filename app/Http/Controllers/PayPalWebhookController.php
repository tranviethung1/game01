<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Services\PayPalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PayPalWebhookController extends Controller
{
    public function __construct(private readonly PayPalService $paypal) {}

    /**
     * Handle incoming PayPal webhook events.
     */
    public function handle(Request $request)
    {
        $body    = $request->getContent();
        $headers = array_change_key_case($request->headers->all(), CASE_LOWER);
        $headers = array_map(fn($v) => is_array($v) ? $v[0] : $v, $headers);

        // Verify webhook signature
        if (config('paypal.verify_webhook') && !$this->paypal->verifyWebhook($headers, $body)) {
            Log::warning('PayPal webhook signature verification failed');
            return response()->json(['error' => 'Signature mismatch'], 400);
        }

        $event    = json_decode($body, true);
        $type     = $event['event_type'] ?? '';
        $resource = $event['resource'] ?? [];

        Log::info('PayPal webhook received', ['type' => $type]);

        match ($type) {
            'PAYMENT.CAPTURE.COMPLETED'  => $this->handleCaptureCompleted($resource),
            'PAYMENT.CAPTURE.DENIED'     => $this->handleCaptureDenied($resource),
            'PAYMENT.CAPTURE.REFUNDED'   => $this->handleCaptureRefunded($resource),
            default                      => null,
        };

        return response()->json(['status' => 'ok']);
    }

    private function handleCaptureCompleted(array $resource): void
    {
        $transactionId = $resource['id'] ?? null;
        $customId      = $resource['custom_id'] ?? null;

        if (!$transactionId) return;

        $donation = Donation::where('paypal_transaction_id', $transactionId)->first()
            ?? Donation::where('uid', $customId)->where('status', 'pending')->latest()->first();

        if ($donation) {
            $donation->update([
                'status'                => 'completed',
                'paypal_transaction_id' => $transactionId,
                'paypal_response'       => $resource,
            ]);
        }
    }

    private function handleCaptureDenied(array $resource): void
    {
        $transactionId = $resource['id'] ?? null;
        $donation = Donation::where('paypal_transaction_id', $transactionId)->first();
        $donation?->update(['status' => 'failed']);
    }

    private function handleCaptureRefunded(array $resource): void
    {
        $transactionId = $resource['id'] ?? null;
        $donation = Donation::where('paypal_transaction_id', $transactionId)->first();
        $donation?->update(['status' => 'refunded']);
    }
}
