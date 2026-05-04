<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\GameUser;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    /**
     * Display a game user's donate profile.
     */
    public function show(string $uid)
    {
        $gameUser = GameUser::where('uid', $uid)->firstOrFail();

        $donations = Donation::where('uid', $uid)
            ->where('status', 'completed')
            ->latest()
            ->paginate(10);

        $totalDonated  = $donations->sum('amount');
        $donationCount = Donation::where('uid', $uid)->where('status', 'completed')->count();

        // Rank among all donors
        $rank = GameUser::where('total_donated', '>', $gameUser->total_donated)->count() + 1;

        return view('profile', compact('gameUser', 'donations', 'donationCount', 'rank'));
    }

    /**
     * Success page after donation.
     */
    public function success(string $uid)
    {
        $gameUser = GameUser::where('uid', $uid)->first();
        $lastDonation = Donation::where('uid', $uid)
            ->where('status', 'completed')
            ->latest()
            ->first();

        return view('success', compact('gameUser', 'lastDonation', 'uid'));
    }
}
