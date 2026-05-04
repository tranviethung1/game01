<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\GameUser;
use App\Services\PayPalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class DonationController extends Controller
{
    public function __construct(private readonly PayPalService $paypal) {}

    /**
     * Home page - show donation form + top donors.
     */
    public function index()
    {
        $topDonors = GameUser::orderByDesc('total_donated')
            ->where('total_donated', '>', 0)
            ->limit(10)
            ->get();

        $recentDonations = Donation::where('status', 'completed')
            ->latest()
            ->limit(10)
            ->get();

        $totalRaised = Donation::where('status', 'completed')->sum('amount');

        return view('home', compact('topDonors', 'recentDonations', 'totalRaised'));
    }

    /**
     * Create a PayPal order (called via AJAX from frontend).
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
            $order = $this->paypal->createOrder(
                $request->uid,
                (float) $request->amount,
                'USD',
                $request->message,
                $request->reward
            );

            Donation::create([
                'uid'              => $request->uid,
                'payment_gateway'  => 'paypal',
                'paypal_order_id'  => $order['id'],
                'amount'           => $request->amount,
                'currency'         => 'USD',
                'status'           => 'pending',
                'message'          => $request->message,
            ]);

            return response()->json([
                'order_id' => $order['id'],
            ]);
        } catch (\Exception $e) {
            Log::error('PayPal create order error', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Cannot create payment. Please try again.'], 500);
        }
    }

    /**
     * Capture the payment after PayPal approval (called via AJAX).
     */
    public function capture(Request $request)
    {
        $request->validate(['order_id' => 'required|string']);

        $orderId = $request->order_id;

        $donation = Donation::where('paypal_order_id', $orderId)->first();
        if (!$donation) {
            return response()->json(['error' => 'Donation record not found.'], 404);
        }

        if ($donation->status === 'completed') {
            return response()->json(['message' => 'Already captured', 'uid' => $donation->uid]);
        }

        try {
            $captureData = $this->paypal->captureOrder($orderId);
            $status      = $captureData['status'] ?? 'UNKNOWN';

            DB::transaction(function () use ($donation, $captureData, $status) {
                $capture = $captureData['purchase_units'][0]['payments']['captures'][0] ?? [];
                $payer   = $captureData['payer'] ?? [];

                $donation->update([
                    'status'                  => $status === 'COMPLETED' ? 'completed' : 'failed',
                    'paypal_transaction_id'   => $capture['id'] ?? null,
                    'paypal_payer_email'      => $payer['email_address'] ?? null,
                    'paypal_payer_name'       => trim(($payer['name']['given_name'] ?? '') . ' ' . ($payer['name']['surname'] ?? '')),
                    'paypal_response'         => $captureData,
                ]);

                if ($status === 'COMPLETED') {
                    // Update or create GameUser profile
                    $gameUser = GameUser::firstOrCreate(
                        ['uid' => $donation->uid],
                        [
                            'username' => $payer['name']['given_name'] ?? null,
                        ]
                    );
                    $gameUser->increment('total_donated', $donation->amount);
                }
            });

            if ($status === 'COMPLETED') {
                return response()->json([
                    'success' => true,
                    'uid'     => $donation->uid,
                    'amount'  => $donation->amount,
                ]);
            }

            return response()->json(['error' => 'Payment not completed. Status: ' . $status], 400);

        } catch (\Exception $e) {
            Log::error('PayPal capture error', ['order_id' => $orderId, 'error' => $e->getMessage()]);
            $donation->update(['status' => 'failed']);
            return response()->json(['error' => 'Capture failed. Please contact support.'], 500);
        }
    }

    /**
     * Transaction history page.
     */
    public function history(Request $request)
    {
        $query = Donation::query()->latest();

        if ($request->filled('uid')) {
            $query->where('uid', $request->uid);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $donations    = $query->paginate(20)->withQueryString();
        $totalRaised  = Donation::where('status', 'completed')->sum('amount');
        $totalDonors  = Donation::where('status', 'completed')->distinct('uid')->count('uid');

        return view('transactions', compact('donations', 'totalRaised', 'totalDonors'));
    }
}
