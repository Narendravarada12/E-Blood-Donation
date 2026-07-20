@extends('layouts.app')
@section('title', 'Blood Requests — E-Blood')
@section('page-title', 'Blood Requests')
@section('page-subtitle', 'Browse and respond to active donation requests')

@section('content')
{{-- Filters --}}
<div class="card mb-5">
    <form method="GET" class="flex flex-wrap gap-3 items-end">
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Blood Group</label>
            <select name="blood_group" class="input w-36">
                <option value="">All Groups</option>
                @foreach($bloodGroups as $bg)
                    <option value="{{ $bg }}" {{ request('blood_group') == $bg ? 'selected' : '' }}>{{ $bg }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Urgency</label>
            <select name="urgency" class="input w-36">
                <option value="">All Levels</option>
                @foreach($urgencyLevels as $u)
                    <option value="{{ $u }}" {{ request('urgency') == $u ? 'selected' : '' }}>{{ ucfirst($u) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">City</label>
            <input type="text" name="city" value="{{ request('city') }}" class="input w-40" placeholder="Search city...">
        </div>
        <button type="submit" class="btn-primary">🔍 Filter</button>
        <a href="{{ route('user.requests') }}" class="btn-secondary">Reset</a>
        <div class="ml-auto">
            <a href="{{ route('user.requests.create') }}" class="btn-primary">➕ New Request</a>
        </div>
    </form>
</div>

{{-- Requests Grid --}}
@forelse($requests as $req)
    <div class="card mb-4 hover:shadow-md transition-shadow border-l-4
        {{ $req->isBoosted() ? 'ring-2 ring-yellow-400 bg-yellow-50/30' : '' }}
        {{ $req->urgency_level === 'critical' ? 'border-red-500' : ($req->urgency_level === 'urgent' ? 'border-orange-400' : 'border-green-400') }}">
        <div class="flex items-start gap-4">
            <div class="w-14 h-14 rounded-xl flex items-center justify-center font-bold text-white text-sm flex-shrink-0
                {{ $req->urgency_level === 'critical' ? 'bg-red-600' : ($req->urgency_level === 'urgent' ? 'bg-orange-500' : 'bg-green-500') }}">
                {{ $req->blood_group }}
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex flex-wrap items-center gap-2 mb-1">
                    <h3 class="text-base font-bold text-gray-800">{{ $req->patient_name }}</h3>
                    @if($req->isBoosted())
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-yellow-400 text-white shadow-sm">
                            <i class="fa-solid fa-bolt mr-1"></i> BOOSTED
                        </span>
                    @endif
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold
                        {{ $req->urgency_level === 'critical' ? 'bg-red-100 text-red-700 border border-red-200' : ($req->urgency_level === 'urgent' ? 'bg-orange-100 text-orange-700 border border-orange-200' : 'bg-green-100 text-green-700 border border-green-200') }}">
                        {{ $req->urgency_level === 'critical' ? '🚨' : ($req->urgency_level === 'urgent' ? '⚠️' : '✅') }}
                        {{ ucfirst($req->urgency_level) }}
                    </span>
                    <span class="text-xs text-gray-400">{{ $req->created_at->diffForHumans() }}</span>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-2 text-xs text-gray-500 mt-2">
                    <div><span class="font-medium text-gray-700">🏥 Hospital:</span> {{ $req->hospital_name }}</div>
                    <div><span class="font-medium text-gray-700">📍 Location:</span> {{ $req->city }}, {{ $req->state }}</div>
                    <div><span class="font-medium text-gray-700">🩸 Units:</span> {{ $req->units_required }} required</div>
                    <div><span class="font-medium text-gray-700">📞 Contact:</span> {{ $req->contact_number }}</div>
                </div>
                @if($req->notes)
                    <p class="text-xs text-gray-400 mt-2 italic">{{ Str::limit($req->notes, 120) }}</p>
                @endif
            </div>
            <div class="flex flex-col gap-2 flex-shrink-0">
                <a href="{{ route('user.requests.show', $req->id) }}" class="btn-primary text-xs px-4 py-2 text-center">View Details</a>
                
                @if($req->user_id === auth()->id() && !$req->isBoosted())
                    <a href="{{ route('user.requests.boost', $req->id) }}" class="inline-flex items-center justify-center gap-1 bg-yellow-400 hover:bg-yellow-500 text-white font-bold py-1.5 px-3 rounded-xl text-[10px] transition shadow-sm">
                        <i class="fa-solid fa-bolt"></i> Boost Request
                    </a>
                @endif

                @if($req->blood_group === auth()->user()->blood_group && auth()->user()->isEligibleToDonate())
                    <a href="{{ route('user.requests.show', $req->id) }}" class="text-xs text-center text-red-600 hover:underline">Donate →</a>
                @endif
            </div>
        </div>
    </div>
@empty
    <div class="card text-center py-12">
        <div class="text-5xl mb-3">🩸</div>
        <h3 class="text-lg font-semibold text-gray-700">No blood requests found</h3>
        <p class="text-gray-400 text-sm mt-1">Try adjusting your filters or check back later.</p>
        <a href="{{ route('user.requests.create') }}" class="btn-primary mt-4 inline-flex">➕ Submit a Request</a>
    </div>
@endforelse

{{-- Pagination --}}
<div class="mt-4">{{ $requests->withQueryString()->links() }}</div>
@endsection
