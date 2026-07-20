@extends('layouts.app')
@section('title', 'My Badges — E-Blood')
@section('page-title', 'My Badges')
@section('page-subtitle', 'Your donation achievements')

@section('content')
<div class="mb-5 card flex items-center gap-4">
    <div class="w-14 h-14 bg-red-600 rounded-2xl flex items-center justify-center text-white text-2xl font-bold">
        {{ strtoupper(substr($user->name, 0, 1)) }}
    </div>
    <div>
        <h2 class="font-bold text-gray-800">{{ $user->name }}</h2>
        <p class="text-sm text-gray-500">Total Donations: <span class="font-semibold text-red-600">{{ $user->donationCount() }}</span></p>
        <p class="text-xs text-gray-400 mt-0.5">{{ $user->eligibilityMessage() }}</p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
    @foreach($badges as $badge)
    @php $isEarned = in_array($badge->id, $earned); @endphp
    <div class="card text-center transition-all {{ $isEarned ? 'border-2 border-yellow-300 shadow-md' : 'opacity-60 grayscale' }}">
        <div class="text-5xl mb-3 {{ $isEarned ? '' : 'filter grayscale' }}">{{ $badge->icon }}</div>
        <h3 class="font-bold text-gray-800 mb-1">{{ $badge->name }}</h3>
        <p class="text-xs text-gray-500 mb-3">{{ $badge->description }}</p>
        <div class="text-xs font-semibold {{ $isEarned ? 'text-green-600' : 'text-gray-400' }}">
            @if($isEarned)
                ✅ Earned!
            @else
                🔒 {{ $badge->threshold }} donation(s) needed
            @endif
        </div>
        @if($isEarned)
        <div class="mt-2 text-xs text-yellow-600 font-medium">
            🏆 Achievement Unlocked
        </div>
        @else
        <div class="mt-3">
            @php $count = $user->donationCount(); $pct = min(100, round(($count / $badge->threshold) * 100)); @endphp
            <div class="h-1.5 bg-gray-100 rounded-full overflow-hidden">
                <div class="h-full bg-red-400 rounded-full" style="width: {{ $pct }}%"></div>
            </div>
            <p class="text-xs text-gray-400 mt-1">{{ $count }}/{{ $badge->threshold }}</p>
        </div>
        @endif
    </div>
    @endforeach
</div>

<div class="mt-6 card">
    <h3 class="font-bold text-gray-800 mb-4">How to Earn Badges</h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm text-gray-600">
        <div class="flex items-center gap-3 bg-gray-50 rounded-xl p-3">
            <span class="text-2xl">🩸</span>
            <div><div class="font-medium">First Donation</div><div class="text-xs text-gray-400">1 donation</div></div>
        </div>
        <div class="flex items-center gap-3 bg-gray-50 rounded-xl p-3">
            <span class="text-2xl">🥉</span>
            <div><div class="font-medium">Bronze Donor</div><div class="text-xs text-gray-400">3 donations</div></div>
        </div>
        <div class="flex items-center gap-3 bg-gray-50 rounded-xl p-3">
            <span class="text-2xl">🥈</span>
            <div><div class="font-medium">Silver Donor</div><div class="text-xs text-gray-400">5 donations</div></div>
        </div>
        <div class="flex items-center gap-3 bg-gray-50 rounded-xl p-3">
            <span class="text-2xl">🥇</span>
            <div><div class="font-medium">Gold Donor</div><div class="text-xs text-gray-400">10 donations</div></div>
        </div>
    </div>
</div>
@endsection
