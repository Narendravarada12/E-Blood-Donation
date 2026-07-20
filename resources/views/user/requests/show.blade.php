@extends('layouts.app')
@section('title', 'Request Details — E-Blood')
@section('page-title', 'Request Details')
@section('page-subtitle', 'Blood request information and donation form')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-5">
        {{-- Request Card --}}
        <div class="card border-l-4 {{ $req->isBoosted() ? 'ring-2 ring-yellow-400 bg-yellow-50/30' : '' }} {{ $req->urgency_level === 'critical' ? 'border-red-500' : ($req->urgency_level === 'urgent' ? 'border-orange-400' : 'border-green-400') }}">
            <div class="flex items-start gap-4 mb-5">
                <div class="w-16 h-16 rounded-2xl flex items-center justify-center font-bold text-white text-lg flex-shrink-0
                    {{ $req->urgency_level === 'critical' ? 'bg-red-600' : ($req->urgency_level === 'urgent' ? 'bg-orange-500' : 'bg-green-500') }}">
                    {{ $req->blood_group }}
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-800">{{ $req->patient_name }}</h2>
                    <div class="flex gap-2 items-center mt-1">
                        @if($req->isBoosted())
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-yellow-400 text-white shadow-sm">
                                <i class="fa-solid fa-bolt mr-1"></i> BOOSTED
                            </span>
                        @endif
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                            {{ $req->urgency_level === 'critical' ? 'bg-red-100 text-red-700' : ($req->urgency_level === 'urgent' ? 'bg-orange-100 text-orange-700' : 'bg-green-100 text-green-700') }}">
                            {{ $req->urgency_level === 'critical' ? '🚨' : ($req->urgency_level === 'urgent' ? '⚠️' : '✅') }} {{ ucfirst($req->urgency_level) }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 text-sm">
                <div class="bg-gray-50 rounded-xl p-3">
                    <div class="text-xs text-gray-400 mb-1">Blood Group</div>
                    <div class="font-bold text-red-600 text-lg">{{ $req->blood_group }}</div>
                </div>
                <div class="bg-gray-50 rounded-xl p-3">
                    <div class="text-xs text-gray-400 mb-1">Units Required</div>
                    <div class="font-bold text-gray-800 text-lg">{{ $req->units_required }}</div>
                </div>
                <div class="bg-gray-50 rounded-xl p-3">
                    <div class="text-xs text-gray-400 mb-1">Units Fulfilled</div>
                    <div class="font-bold text-green-600 text-lg">{{ $req->unitsFulfilled() }}</div>
                </div>
                <div class="bg-gray-50 rounded-xl p-3">
                    <div class="text-xs text-gray-400 mb-1">Status</div>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold
                        {{ $req->status === 'approved' ? 'bg-green-100 text-green-700' : ($req->status === 'fulfilled' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-600') }}">
                        {{ ucfirst($req->status) }}
                    </span>
                </div>
            </div>

            <div class="mt-4 space-y-2 text-sm">
                <div class="flex gap-2"><span class="text-gray-400 w-28 flex-shrink-0">🏥 Hospital:</span><span class="text-gray-700 font-medium">{{ $req->hospital_name }}</span></div>
                <div class="flex gap-2"><span class="text-gray-400 w-28 flex-shrink-0">🏠 Address:</span><span class="text-gray-700">{{ $req->hospital_address }}</span></div>
                <div class="flex gap-2"><span class="text-gray-400 w-28 flex-shrink-0">📍 Location:</span><span class="text-gray-700">{{ $req->city }}, {{ $req->state }}</span></div>
                <div class="flex gap-2"><span class="text-gray-400 w-28 flex-shrink-0">📞 Contact:</span><span class="text-gray-700 font-medium">{{ $req->contact_number }}</span></div>
                @if($req->notes)
                    <div class="flex gap-2"><span class="text-gray-400 w-28 flex-shrink-0">📝 Notes:</span><span class="text-gray-700 italic">{{ $req->notes }}</span></div>
                @endif
                <div class="flex gap-2"><span class="text-gray-400 w-28 flex-shrink-0">📅 Posted:</span><span class="text-gray-700">{{ $req->created_at->format('d M Y, h:i A') }}</span></div>
                <div class="flex gap-2"><span class="text-gray-400 w-28 flex-shrink-0">👤 Requested by:</span><span class="text-gray-700">{{ $req->user->name }}</span></div>
            </div>
        </div>

        {{-- Donations to this request --}}
        @if($req->donations->count())
        <div class="card">
            <h3 class="font-bold text-gray-800 mb-3">Donors Who Responded ({{ $req->donations->count() }})</h3>
            @foreach($req->donations as $don)
                <div class="flex items-center gap-3 py-2 border-b border-gray-50 last:border-0">
                    <div class="w-8 h-8 bg-red-600 rounded-full flex items-center justify-center text-white text-xs font-bold">
                        {{ strtoupper(substr($don->user->name, 0, 1)) }}
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-700">{{ $don->user->name }}</p>
                        <p class="text-xs text-gray-400">{{ $don->donated_at->format('d M Y') }} · {{ $don->units }} unit(s)</p>
                    </div>
                    <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full">Donated</span>
                </div>
            @endforeach
        </div>
        @endif
    </div>

    {{-- Donate Sidebar --}}
    <div class="space-y-4">
        @if($canDonate)
        <div class="card border-2 border-red-100">
            <div class="text-center mb-4">
                <div class="text-3xl mb-2">🩸</div>
                <h3 class="font-bold text-gray-800">You can donate!</h3>
                <p class="text-xs text-gray-500 mt-1">Your blood group matches this request.</p>
            </div>
            <form method="POST" action="{{ route('user.donate', $req->id) }}">
                @csrf
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Units to Donate</label>
                    <select name="units" class="input">
                        <option value="1">1 Unit</option>
                        <option value="2">2 Units</option>
                    </select>
                </div>
                <button type="submit" class="w-full py-3 bg-red-600 text-white font-bold rounded-xl hover:bg-red-700 transition"
                    onclick="return confirm('Confirm donation? This cannot be undone.')">
                    🩸 Donate Blood
                </button>
            </form>
        </div>
        @elseif($req->status === 'fulfilled')
        <div class="card text-center">
            <div class="text-3xl mb-2">✅</div>
            <p class="text-sm font-semibold text-green-600">This request has been fulfilled!</p>
            <p class="text-xs text-gray-400 mt-1">Thank you to all donors.</p>
        </div>
        @else
        <div class="card text-center">
            <div class="text-2xl mb-2">ℹ️</div>
            <p class="text-sm text-gray-500">
                @if(auth()->user()->blood_group !== $req->blood_group)
                    Your blood group ({{ auth()->user()->blood_group }}) doesn't match this request ({{ $req->blood_group }}).
                @else
                    {{ auth()->user()->eligibilityMessage() }}
                @endif
            </p>
        </div>
        @endif

        {{-- Progress --}}
        <div class="card">
            <h3 class="font-bold text-gray-800 mb-3 text-sm">Fulfillment Progress</h3>
            @php $pct = min(100, round(($req->unitsFulfilled() / max(1, $req->units_required)) * 100)) @endphp
            <div class="flex justify-between text-xs text-gray-500 mb-1">
                <span>{{ $req->unitsFulfilled() }} of {{ $req->units_required }} units</span>
                <span>{{ $pct }}%</span>
            </div>
            <div class="h-3 bg-gray-100 rounded-full overflow-hidden">
                <div class="h-full bg-red-500 rounded-full transition-all" style="width: {{ $pct }}%"></div>
            </div>
        </div>

        @if($req->user_id === auth()->id() && !$req->isBoosted())
            <div class="card bg-yellow-50 border border-yellow-200">
                <h3 class="font-bold text-gray-800 text-sm mb-2">Need more visibility?</h3>
                <p class="text-xs text-gray-500 mb-3">Boost your request to the top of the list for 3 days.</p>
                <a href="{{ route('user.requests.boost', $req->id) }}" class="w-full inline-flex items-center justify-center gap-2 py-2.5 bg-yellow-400 text-white font-bold rounded-xl hover:bg-yellow-500 transition shadow-sm text-sm">
                    <i class="fa-solid fa-bolt"></i> Boost Request
                </a>
            </div>
        @endif

        <a href="{{ route('user.requests') }}" class="btn-secondary w-full justify-center">← Back to Requests</a>
    </div>
</div>
@endsection
