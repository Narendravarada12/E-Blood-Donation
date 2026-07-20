<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BloodRequest;
use App\Models\User;
use App\Models\Donation;

class LandingController extends Controller
{
    public function index()
    {
        $stats = [
            'donors'    => User::where('is_active', true)->count(),
            'requests'  => BloodRequest::where('status', 'approved')->count(),
            'donations' => Donation::where('status', 'completed')->count(),
            'lives'     => Donation::where('status', 'completed')->count() * 3, // Each donation saves 3 lives
        ];

        return view('landing', compact('stats'));
    }
}
