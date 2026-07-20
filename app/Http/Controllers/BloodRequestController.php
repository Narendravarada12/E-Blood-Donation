<?php

namespace App\Http\Controllers;

use App\Models\BloodRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BloodRequestController extends Controller
{
    private const BLOOD_GROUPS   = ['A+','A-','B+','B-','O+','O-','AB+','AB-'];
    private const URGENCY_LEVELS = ['normal', 'urgent', 'critical'];

    public function index(Request $request)
    {
        $query = BloodRequest::with('user')->where('status', 'approved');

        if ($request->filled('blood_group')) {
            $query->where('blood_group', $request->blood_group);
        }
        if ($request->filled('urgency')) {
            $query->where('urgency_level', $request->urgency);
        }
        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }

        $requests = $query
            ->orderBy('is_boosted', 'desc')
            ->orderByRaw("CASE urgency_level WHEN 'critical' THEN 1 WHEN 'urgent' THEN 2 WHEN 'normal' THEN 3 ELSE 4 END")
            ->latest()
            ->paginate(10);

        return view('user.requests.index', [
            'requests'     => $requests,
            'bloodGroups'  => self::BLOOD_GROUPS,
            'urgencyLevels'=> self::URGENCY_LEVELS,
        ]);
    }

    public function create()
    {
        return view('user.requests.create', [
            'bloodGroups'  => self::BLOOD_GROUPS,
            'urgencyLevels'=> self::URGENCY_LEVELS,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'blood_group'      => ['required', 'in:' . implode(',', self::BLOOD_GROUPS)],
            'units_required'   => ['required', 'integer', 'min:1', 'max:10'],
            'hospital_name'    => ['required', 'string', 'max:255'],
            'hospital_address' => ['required', 'string', 'max:500'],
            'city'             => ['required', 'string', 'max:100'],
            'state'            => ['required', 'string', 'max:100'],
            'urgency_level'    => ['required', 'in:' . implode(',', self::URGENCY_LEVELS)],
            'patient_name'     => ['required', 'string', 'max:255'],
            'contact_number'   => ['required', 'string', 'max:20'],
            'notes'            => ['nullable', 'string', 'max:1000'],
        ]);

        $data['user_id'] = Auth::id();
        $data['status']  = 'pending';

        BloodRequest::create($data);

        return redirect()->route('user.requests')->with('success', 'Blood request submitted successfully! It will be visible after admin approval.');
    }

    public function show(int $id)
    {
        $req     = BloodRequest::with(['user', 'donations.user'])->findOrFail($id);
        $canDonate = Auth::user()->isEligibleToDonate()
            && Auth::user()->blood_group === $req->blood_group
            && $req->status === 'approved';

        return view('user.requests.show', compact('req', 'canDonate'));
    }

    // API
    public function apiRequests()
    {
        $requests = BloodRequest::where('status', 'approved')
            ->orderBy('is_boosted', 'desc')
            ->orderByRaw("CASE urgency_level WHEN 'critical' THEN 1 WHEN 'urgent' THEN 2 WHEN 'normal' THEN 3 ELSE 4 END")
            ->latest()
            ->paginate(20);

        return response()->json($requests);
    }
}
