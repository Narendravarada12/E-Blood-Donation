<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Donation;
use App\Models\BloodRequest;

class BloodVaultController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('user.vault', compact('user'));
    }

    public function donateToBank(Request $request)
    {
        $user = Auth::user();

        if (!$user->isEligibleToDonate()) {
            return back()->withErrors(['error' => $user->eligibilityMessage()]);
        }

        // Create a donation to the system bank (ID 0 or null)
        Donation::create([
            'user_id' => $user->id,
            'blood_request_id' => null, // null signifies donation to bank
            'units' => 1,
            'donated_at' => now(),
            'status' => 'completed'
        ]);

        // Reward with blood credits
        $user->increment('blood_credits', 1);
        $user->update(['last_donation_date' => now()->toDateString()]);

        return back()->with('success', 'Thank you! 1 Blood Credit has been added to your vault for future needs.');
    }

    public function redeemFromVault(Request $request)
    {
        $user = Auth::user();

        if ($user->blood_credits < 1) {
            return back()->withErrors(['error' => 'You do not have enough blood credits in your vault.']);
        }

        $request->validate([
            'patient_name' => 'required|string|max:255',
            'hospital_name' => 'required|string|max:255',
            'units_needed' => 'required|integer|min:1|max:'.$user->blood_credits,
        ]);

        // Consume credits
        $user->decrement('blood_credits', $request->units_needed);

        // Create an automatically fulfilled blood request from the vault
        BloodRequest::create([
            'user_id' => $user->id,
            'patient_name' => $request->patient_name,
            'hospital_name' => $request->hospital_name,
            'blood_group' => $user->blood_group, // Assuming family uses same pool or user's type
            'units_required' => $request->units_needed,
            'urgency_level' => 'normal',
            'city' => $user->city,
            'state' => $user->state,
            'contact_number' => $user->phone,
            'status' => 'fulfilled', // Automatically fulfilled from vault
            'is_boosted' => true,
        ]);

        return back()->with('success', 'Request fulfilled! The required units have been released from the Blood Vault for ' . $request->patient_name);
    }
}
