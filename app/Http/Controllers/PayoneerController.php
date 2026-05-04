<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\GameUser;
use App\Services\PayoneerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class PayoneerController extends Controller
{
    public function __construct(private readonly PayoneerService $payoneer) {}

    /**
     * Create a Payoneer payment session and return the redirect URL.
     */
    public function create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'uid'     => 'required|string|max:50|regex:/^[a-zA-Z0-9_-]+$/',
            'amount'  => 'required|numeric|min:1|max:1000',
            'message' => 'nullable|string|max:200',
            'reward'  => 'nullable|string|in:thank you perk,cosmetic,early access (no guarantee)',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $result = $this->payoneer->createPayment(
                $request->uid,
                (float) $request->amount,
                'USD',
                $request->message,
                $request->reward,
            );

            Donation::create([
                'uid'             => $request->uid,
                'payment_gateway' => 'payoneer',
                'payoneer_list_id' => $result['list_id'],
                'amount'          => $request->amount,
                'currency'        => 'USD',
                'status'          => 'pending',
                'message'         => $request->message,
            ]);

            return response()->json([
                'redirect_url' => $result['redirect_url'],
            ]);
        } catch (\Exception $e) {
            Log::error('Payoneer create payment error', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Cannot create payment. Please try again.'], 500);
        }
    }

    /**
     * Handle return from Payoneer after successful payment.
     */
    public function handleReturn(Request $request)
    {
        $transactionId = $request->query('transaction_id');

        $donation = Donation::where('payoneer_list_id', $transactionId)
            ->orWhere('payoneer_list_id', 'like', "%{$transactionId}%")
            ->first();

        if ($donation && $donation->status === 'pending') {
            try {
                $status = $this->payoneer->getPaymentStatus($donation->payoneer_list_id);
                $interactionReason = $status['interactionReason'] ?? $status['status'] ?? 'UNKNOWN';

                if (in_array($interactionReason, ['PROCEED', 'CHARGED'])) {
                    DB::transaction(function () use ($donation, $status) {
                        $donation->update([
                            'status'                    => 'completed',
                            'payoneer_transaction_id'   => $status['identification']['transactionId'] ?? null,
                            'payoneer_response'         => $status,
                        ]);

                        $gameUser = GameUser::firstOrCreate(
                            ['uid' => $donation->uid],
                            ['username' => null],
                        );
                        $gameUser->increment('total_donated', $donation->amount);
                    });
                }
            } catch (\Exception $e) {
                Log::error('Payoneer return status check failed', ['error' => $e->getMessage()]);
            }
        }

        $uid = $donation?->uid ?? $request->query('uid', '');

        return redirect()->route('profile.success', ['uid' => $uid]);
    }

    /**
     * Handle cancellation from Payoneer.
     */
    public function cancel(Request $request)
    {
        $transactionId = $request->query('transaction_id');

        if ($transactionId) {
            Donation::where('payoneer_list_id', $transactionId)
                ->where('status', 'pending')
                ->update(['status' => 'cancelled']);
        }

        return redirect()->route('home')->with('error', 'Payment was cancelled.');
    }

    /**
     * Handle Payoneer webhook notifications.
     */
    public function webhook(Request $request)
    {
        $body      = $request->getContent();
        $signature = $request->header('X-Payoneer-Signature', '');

        if (!$this->payoneer->verifyWebhook($signature, $body)) {
            Log::warning('Payoneer webhook signature verification failed');
            return response()->json(['error' => 'Signature mismatch'], 400);
        }

        $event = json_decode($body, true);
        $type  = $event['statusCode'] ?? $event['event_type'] ?? '';

        Log::info('Payoneer webhook received', ['type' => $type, 'body' => $event]);

        $listId        = $event['listId'] ?? $event['transactionId'] ?? null;
        $transactionId = $event['identification']['transactionId'] ?? $event['longId'] ?? null;
        $payerEmail    = $event['customer']['email'] ?? null;
        $payerName     = trim(($event['customer']['firstName'] ?? '') . ' ' . ($event['customer']['lastName'] ?? ''));

        if (!$listId) {
            return response()->json(['status' => 'ignored']);
        }

        $donation = Donation::where('payoneer_list_id', $listId)
            ->orWhere('payoneer_transaction_id', $transactionId)
            ->first();

        if (!$donation) {
            Log::warning('Payoneer webhook: donation not found', ['list_id' => $listId]);
            return response()->json(['status' => 'not_found'], 404);
        }

        match ($type) {
            'charged', 'CHARGED', 'paid', 'PAID' => $this->handleCharged($donation, $transactionId, $payerEmail, $payerName, $event),
            'failed', 'FAILED', 'declined'       => $donation->update(['status' => 'failed', 'payoneer_response' => $event]),
            'refunded', 'REFUNDED'                => $donation->update(['status' => 'refunded', 'payoneer_response' => $event]),
            default                               => null,
        };

        return response()->json(['status' => 'ok']);
    }

    private function handleCharged(Donation $donation, ?string $transactionId, ?string $email, ?string $name, array $event): void
    {
        if ($donation->status === 'completed') {
            return;
        }

        DB::transaction(function () use ($donation, $transactionId, $email, $name, $event) {
            $donation->update([
                'status'                  => 'completed',
                'payoneer_transaction_id' => $transactionId,
                'payoneer_payer_email'    => $email,
                'payoneer_payer_name'     => $name ?: null,
                'payoneer_response'       => $event,
            ]);

            $gameUser = GameUser::firstOrCreate(
                ['uid' => $donation->uid],
                ['username' => $name ?: null],
            );
            $gameUser->increment('total_donated', $donation->amount);
        });
    }
}
