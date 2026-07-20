<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\User;
use App\Models\BloodRequest;
use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // ── Auth ──────────────────────────────────────────────────
    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::guard('admin')->attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['email' => 'Invalid admin credentials.'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }

    // ── Dashboard ─────────────────────────────────────────────
    public function dashboard()
    {
        $stats = [
            'total_users'      => User::count(),
            'active_requests'  => BloodRequest::where('status', 'approved')->count(),
            'total_donations'  => Donation::where('status', 'completed')->count(),
            'total_credits'    => User::sum('blood_credits'),
            'pending_verifications' => User::where('is_verified', false)->count(),
        ];

        // Chart 1: Blood Group Distribution (User Base)
        $bloodGroupData = User::select('blood_group', \DB::raw('count(*) as count'))
            ->groupBy('blood_group')
            ->pluck('count', 'blood_group')
            ->toArray();

        // Chart 2: Request Status
        $requestStatusData = BloodRequest::select('status', \DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        // Chart 3: Donation Trends (Last 6 Months)
        $monthlyDonations = Donation::where('status', 'completed')
            ->where('donated_at', '>=', now()->subMonths(6))
            ->select(\DB::raw("strftime('%m', donated_at) as month"), \DB::raw('count(*) as count'))
            ->groupBy('month')
            ->pluck('count', 'month')
            ->toArray();

        $recentRequests = BloodRequest::with('user')->latest()->take(5)->get();
        $recentUsers    = User::latest()->take(5)->get();
        $unverifiedUsers = User::where('is_verified', false)->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentRequests', 'recentUsers', 'bloodGroupData', 'requestStatusData', 'monthlyDonations', 'unverifiedUsers'));
    }

    // ── Users ─────────────────────────────────────────────────
    public function users(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(fn($sq) => $sq->where('name', 'like', "%$q%")->orWhere('email', 'like', "%$q%")->orWhere('phone', 'like', "%$q%"));
        }
        if ($request->filled('blood_group')) {
            $query->where('blood_group', $request->blood_group);
        }
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $users = $query->withCount('donations')->latest()->paginate(15);

        return view('admin.users', ['users' => $users, 'bloodGroups' => ['A+','A-','B+','B-','O+','O-','AB+','AB-']]);
    }

    public function editUser(int $id)
    {
        $user = User::findOrFail($id);
        $bloodGroups = ['A+','A-','B+','B-','O+','O-','AB+','AB-'];
        return view('admin.users_edit', compact('user', 'bloodGroups'));
    }

    public function updateUser(Request $request, int $id)
    {
        $user = User::findOrFail($id);
        
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|unique:users,email,'.$id,
            'phone'       => 'required|string',
            'blood_group' => 'required|string',
            'city'        => 'required|string',
            'state'       => 'required|string',
            'age'         => 'required|integer|min:18',
        ]);

        $user->update($data);

        return redirect()->route('admin.users')->with('success', "User {$user->name} updated successfully.");
    }

    public function toggleUser(int $id)
    {
        $user = User::findOrFail($id);
        $user->update(['is_active' => !$user->is_active]);

        return back()->with('success', "User {$user->name} has been " . ($user->is_active ? 'activated' : 'deactivated') . '.');
    }

    public function verifyUser(int $id)
    {
        $user = User::findOrFail($id);
        $user->update(['is_verified' => !$user->is_verified]);

        return back()->with('success', "User {$user->name} verification status has been updated.");
    }

    public function deleteUser(int $id)
    {
        User::findOrFail($id)->delete();
        return back()->with('success', 'User deleted successfully.');
    }

    // ── Blood Requests ────────────────────────────────────────
    public function requests(Request $request)
    {
        $query = BloodRequest::with('user');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('blood_group')) {
            $query->where('blood_group', $request->blood_group);
        }
        if ($request->filled('urgency')) {
            $query->where('urgency_level', $request->urgency);
        }

        $requests = $query->orderByRaw("CASE urgency_level WHEN 'critical' THEN 1 WHEN 'urgent' THEN 2 WHEN 'normal' THEN 3 ELSE 4 END")->latest()->paginate(15);

        return view('admin.requests', ['requests' => $requests, 'bloodGroups' => ['A+','A-','B+','B-','O+','O-','AB+','AB-']]);
    }

    public function approveRequest(int $id)
    {
        BloodRequest::findOrFail($id)->update(['status' => 'approved']);
        return back()->with('success', 'Request approved and is now visible to donors.');
    }

    public function rejectRequest(int $id)
    {
        BloodRequest::findOrFail($id)->update(['status' => 'rejected']);
        return back()->with('success', 'Request has been rejected.');
    }

    // ── Donations ─────────────────────────────────────────────
    public function donations(Request $request)
    {
        $donations = Donation::with(['user', 'bloodRequest'])
            ->latest()
            ->paginate(15);

        return view('admin.donations', compact('donations'));
    }

    public function searchDonors(Request $request)
    {
        $donors = User::where('is_active', true)
            ->when($request->blood_group, fn($q) => $q->where('blood_group', $request->blood_group))
            ->when($request->city,        fn($q) => $q->where('city', 'like', '%'.$request->city.'%'))
            ->select('id','name','blood_group','city','state','phone','email')
            ->get();

        return response()->json($donors);
    }
}
