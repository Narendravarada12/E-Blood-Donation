@extends('layouts.app')
@section('title', 'Find Donors — E-Blood')
@section('page-title', 'Find Donors')
@section('page-subtitle', 'Search for blood donors near you')

@section('content')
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
            <label class="block text-xs font-medium text-gray-600 mb-1">City</label>
            <input type="text" name="city" value="{{ request('city') }}" class="input w-40" placeholder="e.g. Delhi">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">State</label>
            <input type="text" name="state" value="{{ request('state') }}" class="input w-40" placeholder="e.g. Punjab">
        </div>
        <button type="submit" class="btn-primary">🔍 Search Donors</button>
        <a href="{{ route('user.donors') }}" class="btn-secondary">Reset</a>
    </form>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    @forelse($donors as $donor)
    <div class="card hover:shadow-md transition-shadow">
        <div class="flex items-center gap-4 mb-4">
            <div class="w-12 h-12 bg-red-600 rounded-2xl flex items-center justify-center text-white text-lg font-bold flex-shrink-0">
                {{ strtoupper(substr($donor->name, 0, 1)) }}
            </div>
            <div class="flex-1 min-w-0">
                <h3 class="font-bold text-gray-800 truncate flex items-center gap-1">
                    {{ $donor->name }}
                    @if($donor->isPremium())
                        <span title="Premium Life Saver" class="text-yellow-500 text-[10px]">
                            <i class="fa-solid fa-crown shadow-sm"></i>
                        </span>
                    @endif
                </h3>
                <p class="text-xs text-gray-500">{{ $donor->city }}, {{ $donor->state }}</p>
            </div>
            <span class="w-12 h-10 bg-red-100 text-red-700 rounded-xl flex items-center justify-center font-bold text-sm flex-shrink-0">
                {{ $donor->blood_group }}
            </span>
        </div>
        <div class="grid grid-cols-2 gap-2 text-xs">
            <div class="bg-gray-50 rounded-lg px-3 py-2">
                <div class="text-gray-400">Age</div>
                <div class="font-medium text-gray-700">{{ $donor->age }} yrs</div>
            </div>
            <div class="bg-gray-50 rounded-lg px-3 py-2">
                <div class="text-gray-400">Donations</div>
                <div class="font-medium text-gray-700">{{ $donor->donationCount() }}</div>
            </div>
            <div class="col-span-2 bg-gray-50 rounded-lg px-3 py-2">
                <div class="text-gray-400">Last Donated</div>
                <div class="font-medium text-gray-700">{{ $donor->last_donation_date ? $donor->last_donation_date->format('d M Y') : 'Never' }}</div>
            </div>
        </div>
        <div class="mt-3 pt-3 border-t border-gray-50 flex items-center justify-between">
            @if($donor->isEligibleToDonate())
                <span class="text-xs text-green-600 font-medium">✅ Eligible</span>
            @else
                <span class="text-xs text-yellow-600 font-medium">⏳ Not yet</span>
            @endif
            <a href="tel:{{ $donor->phone }}" class="text-xs text-red-600 hover:underline font-medium">📞 {{ $donor->phone }}</a>
        </div>
    </div>
    @empty
    <div class="col-span-3 card text-center py-12">
        <div class="text-4xl mb-3">🔍</div>
        <h3 class="text-lg font-semibold text-gray-700">No donors found</h3>
        <p class="text-gray-400 text-sm mt-1">Try a different blood group or location.</p>
    </div>
    @endforelse
</div>
<div class="mt-5">{{ $donors->withQueryString()->links() }}</div>
@endsection
