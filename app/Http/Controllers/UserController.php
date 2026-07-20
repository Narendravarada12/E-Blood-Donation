<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\BloodRequest;
use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    private const BLOOD_GROUPS = ['A+','A-','B+','B-','O+','O-','AB+','AB-'];

    public function dashboard()
    {
        $user         = Auth::user();
        $activeRequests = BloodRequest::where('status', 'approved')
            ->orderBy('is_boosted', 'desc')
            ->orderByRaw("CASE urgency_level WHEN 'critical' THEN 1 WHEN 'urgent' THEN 2 WHEN 'normal' THEN 3 ELSE 4 END")
            ->latest()
            ->take(5)
            ->get();

        $recentDonations = $user->donations()->with('bloodRequest')->latest()->take(5)->get();
        $stats = [
            'total_donations'    => $user->donationCount(),
            'active_requests'    => BloodRequest::where('status', 'approved')->count(),
            'my_requests'        => $user->bloodRequests()->count(),
            'is_eligible'        => $user->isEligibleToDonate(),
            'eligibility_msg'    => $user->eligibilityMessage(),
        ];

        return view('user.dashboard', compact('user', 'activeRequests', 'recentDonations', 'stats'));
    }

    public function profile()
    {
        $user = Auth::user();
        return view('user.profile', ['user' => $user, 'bloodGroups' => self::BLOOD_GROUPS]);
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name'               => ['required', 'string', 'max:255'],
            'phone'              => ['required', 'string', 'max:20'],
            'blood_group'        => ['required', 'in:' . implode(',', self::BLOOD_GROUPS)],
            'city'               => ['required', 'string', 'max:100'],
            'state'              => ['required', 'string', 'max:100'],
            'age'                => ['required', 'integer', 'min:18', 'max:65'],

            'is_available'       => ['boolean'],
            'current_password'   => ['nullable', 'string'],
            'new_password'       => ['nullable', 'confirmed', 'min:8'],
        ]);

        if (!empty($data['current_password'])) {
            if (!Hash::check($data['current_password'], $user->password)) {
                return back()->withErrors(['current_password' => 'Current password is incorrect.']);
            }
            $user->password = Hash::make($data['new_password']);
        }

        $user->fill([
            'name'               => $data['name'],
            'phone'              => $data['phone'],
            'blood_group'        => $data['blood_group'],
            'city'               => $data['city'],
            'state'              => $data['state'],
            'age'                => $data['age'],

            'is_available'       => $request->boolean('is_available'),
        ])->save();

        return back()->with('success', 'Profile updated successfully!');
    }

    public function nearbyDonors(Request $request)
    {
        $query = User::where('is_active', true)
            ->where('is_available', true)
            ->where('id', '!=', Auth::id());

        if ($request->filled('blood_group')) {
            $query->where('blood_group', $request->blood_group);
        }
        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }
        if ($request->filled('state')) {
            $query->where('state', 'like', '%' . $request->state . '%');
        }

        $donors = $query->paginate(12);

        return view('user.donors', ['donors' => $donors, 'bloodGroups' => self::BLOOD_GROUPS]);
    }

    public function badges()
    {
        $user   = Auth::user();
        $badges = \App\Models\Badge::all();
        $earned = $user->badges()->pluck('badge_id')->toArray();

        return view('user.badges', compact('user', 'badges', 'earned'));
    }

    // API
    public function apiDonors(Request $request)
    {
        $donors = User::where('is_active', true)
            ->where('is_available', true)
            ->when($request->blood_group, fn($q) => $q->where('blood_group', $request->blood_group))
            ->when($request->city,        fn($q) => $q->where('city', 'like', '%'.$request->city.'%'))
            ->select('id','name','blood_group','city','state','phone')
            ->paginate(20);

        return response()->json($donors);
    }
}
