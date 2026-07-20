<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\BloodRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DonationController extends Controller
{
    public function userHistory()
    {
        $donations = Auth::user()
            ->donations()
            ->with('bloodRequest')
            ->latest()
            ->paginate(10);

        return view('user.donations', compact('donations'));
    }

    public function donate(Request $request, int $requestId)
    {
        $user    = Auth::user();
        $bloodReq = BloodRequest::findOrFail($requestId);

        if (!$user->isEligibleToDonate()) {
            return back()->withErrors(['donate' => $user->eligibilityMessage()]);
        }

        if ($user->blood_group !== $bloodReq->blood_group) {
            return back()->withErrors(['donate' => 'Your blood group does not match the request.']);
        }

        if ($bloodReq->status !== 'approved') {
            return back()->withErrors(['donate' => 'This request is no longer active.']);
        }

        $request->validate(['units' => 'required|integer|min:1|max:2']);

        Donation::create([
            'user_id'          => $user->id,
            'blood_request_id' => $bloodReq->id,
            'units'            => $request->units,
            'donated_at'       => now(),
            'status'           => 'completed',
        ]);

        // Update last donation date
        $user->update(['last_donation_date' => now()->toDateString()]);

        // Award badges
        $user->awardBadges();

        // Mark request fulfilled if units met
        $fulfilled = $bloodReq->unitsFulfilled();
        if ($fulfilled >= $bloodReq->units_required) {
            $bloodReq->update(['status' => 'fulfilled']);
        }

        return back()->with('success', 'Thank you for donating! You may have earned a new badge — check your profile.');
    }
}
