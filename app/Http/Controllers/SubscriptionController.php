<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
{
    public function showPremium()
    {
        return view('user.premium');
    }

    public function subscribe(Request $request)
    {
        $user = Auth::user();
        
        // Mock payment processing logic here...
        // Assuming payment succeeds:
        
        $user->is_premium = true;
        $user->premium_until = now()->addMonth();
        $user->save();

        return redirect()->route('user.dashboard')->with('success', 'You are now a Premium Member! Thank you for supporting the platform.');
    }

    public function boostRequest($id)
    {
        $request = \App\Models\BloodRequest::findOrFail($id);
        
        // Ensure only the creator can boost it
        if ($request->user_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Unauthorized action.');
        }

        return view('user.boost', compact('request'));
    }

    public function processBoost(Request $request, $id)
    {
        $bloodRequest = \App\Models\BloodRequest::findOrFail($id);
        
        if ($bloodRequest->user_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Unauthorized action.');
        }

        // Mock payment processing logic here...
        // Assuming payment succeeds:

        $bloodRequest->is_boosted = true;
        $bloodRequest->boosted_until = now()->addDays(3);
        $bloodRequest->save();

        return redirect()->route('user.requests.show', $bloodRequest->id)
            ->with('success', 'Your request has been BOOSTED and is now highly visible!');
    }
}
