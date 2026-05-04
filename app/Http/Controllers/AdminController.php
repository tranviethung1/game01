<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\GameUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function showLogin()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $credentials = [
            'name'     => $request->username,
            'password' => $request->password,
            'is_admin' => true,
        ];

        if (Auth::guard('admin')->attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['username' => 'Invalid admin credentials.'])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    public function dashboard(Request $request)
    {
        $query = Donation::query()->latest();

        if ($request->filled('uid')) {
            $query->where('uid', $request->uid);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('gateway')) {
            $query->where('payment_gateway', $request->gateway);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $donations   = $query->paginate(25)->withQueryString();
        $totalRaised = Donation::where('status', 'completed')->sum('amount');
        $totalDonors = Donation::where('status', 'completed')->distinct('uid')->count('uid');
        $pending     = Donation::where('status', 'pending')->count();
        $failed      = Donation::where('status', 'failed')->count();

        return view('admin.dashboard', compact('donations', 'totalRaised', 'totalDonors', 'pending', 'failed'));
    }

    public function updateStatus(Request $request, Donation $donation)
    {
        $request->validate([
            'status' => 'required|in:pending,completed,failed,refunded',
        ]);

        $oldStatus = $donation->status;
        $newStatus = $request->status;

        $donation->update(['status' => $newStatus]);

        if ($oldStatus !== 'completed' && $newStatus === 'completed') {
            $gameUser = GameUser::firstOrCreate(['uid' => $donation->uid]);
            $gameUser->increment('total_donated', $donation->amount);
        } elseif ($oldStatus === 'completed' && $newStatus !== 'completed') {
            $gameUser = GameUser::where('uid', $donation->uid)->first();
            if ($gameUser) {
                $gameUser->decrement('total_donated', $donation->amount);
            }
        }

        return back()->with('success', "Transaction #{$donation->id} status updated to {$newStatus}.");
    }

    public function destroy(Donation $donation)
    {
        if ($donation->status === 'completed') {
            $gameUser = GameUser::where('uid', $donation->uid)->first();
            if ($gameUser) {
                $gameUser->decrement('total_donated', $donation->amount);
            }
        }

        $id = $donation->id;
        $donation->delete();

        return back()->with('success', "Transaction #{$id} deleted.");
    }
}
