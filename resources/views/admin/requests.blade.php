@extends('layouts.admin')
@section('title', 'Blood Requests — Admin')
@section('page-title', 'Manage Requests')

@section('content')
{{-- Filter Section --}}
<div class="bg-white rounded-[2.5rem] p-8 shadow-sm border border-gray-100 mb-8">
    <form method="GET" class="flex flex-wrap gap-4 items-end">
        <div>
            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Filter Status</label>
            <select name="status" class="bg-gray-50 border-none rounded-2xl py-3 px-4 focus:ring-2 focus:ring-red-500 transition w-40">
                <option value="">All Requests</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending Approval</option>
                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Live/Approved</option>
                <option value="fulfilled" {{ request('status') == 'fulfilled' ? 'selected' : '' }}>Fulfilled</option>
                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
            </select>
        </div>
        <div>
            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Blood Group</label>
            <select name="blood_group" class="bg-gray-50 border-none rounded-2xl py-3 px-4 focus:ring-2 focus:ring-red-500 transition w-32">
                <option value="">All Types</option>
                @foreach($bloodGroups as $bg)
                    <option value="{{ $bg }}" {{ request('blood_group') == $bg ? 'selected' : '' }}>{{ $bg }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Urgency</label>
            <select name="urgency" class="bg-gray-50 border-none rounded-2xl py-3 px-4 focus:ring-2 focus:ring-red-500 transition w-32">
                <option value="">All Levels</option>
                <option value="normal" {{ request('urgency') == 'normal' ? 'selected' : '' }}>Normal</option>
                <option value="urgent" {{ request('urgency') == 'urgent' ? 'selected' : '' }}>Urgent</option>
                <option value="critical" {{ request('urgency') == 'critical' ? 'selected' : '' }}>Critical</option>
            </select>
        </div>
        <button type="submit" class="bg-red-600 text-white px-8 py-3 rounded-2xl font-black hover:bg-red-700 transition shadow-lg shadow-red-500/20">
            Apply Filters
        </button>
        <a href="{{ route('admin.requests') }}" class="text-xs font-bold text-gray-400 hover:text-red-600 transition mb-3">Reset</a>
    </form>
</div>

{{-- Requests Table --}}
<div class="bg-white rounded-[3rem] shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50/50 border-b border-gray-100 text-[10px] font-black text-gray-400 uppercase tracking-widest text-left">
                    <th class="px-8 py-5">Patient & Requester</th>
                    <th class="px-8 py-5">Hospital & Units</th>
                    <th class="px-8 py-5">Urgency & Priority</th>
                    <th class="px-8 py-5">Current Status</th>
                    <th class="px-8 py-5 text-right">Verification Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($requests as $req)
                <tr class="group hover:bg-gray-50/80 transition-colors {{ $req->is_boosted ? 'bg-yellow-50/30' : '' }}">
                    <td class="px-8 py-6">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 bg-red-50 text-red-600 rounded-xl flex items-center justify-center font-black text-xs">
                                {{ $req->blood_group }}
                            </div>
                            <div>
                                <p class="text-sm font-black text-gray-800">{{ $req->patient_name }}</p>
                                <p class="text-[10px] text-gray-400 uppercase tracking-widest">By {{ $req->user->name }} · {{ $req->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-6">
                        <div class="text-sm font-bold text-gray-700">{{ $req->hospital_name }}</div>
                        <div class="text-[10px] text-gray-400 uppercase tracking-widest">{{ $req->units_required }} Unit(s) Needed</div>
                    </td>
                    <td class="px-8 py-6">
                        <div class="flex items-center gap-3">
                            <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest 
                                {{ $req->urgency_level === 'critical' ? 'bg-red-600 text-white animate-pulse' : ($req->urgency_level === 'urgent' ? 'bg-orange-100 text-orange-600' : 'bg-blue-100 text-blue-600') }}">
                                {{ $req->urgency_level }}
                            </span>
                            @if($req->is_boosted)
                                <span class="bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded text-[10px] font-black uppercase"><i class="fa-solid fa-bolt"></i> Boosted</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-8 py-6">
                        <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest
                            {{ $req->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : ($req->status === 'approved' ? 'bg-green-100 text-green-700' : ($req->status === 'fulfilled' ? 'bg-blue-100 text-blue-700' : 'bg-red-100 text-red-700')) }}">
                            {{ $req->status }}
                        </span>
                    </td>
                    <td class="px-8 py-6">
                        <div class="flex items-center justify-end gap-3">
                            @if($req->status === 'pending')
                                <form method="POST" action="{{ route('admin.requests.approve', $req->id) }}">
                                    @csrf @method('PUT')
                                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-xl text-[10px] font-black hover:bg-green-700 transition shadow-sm">
                                        Approve
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.requests.reject', $req->id) }}">
                                    @csrf @method('PUT')
                                    <button type="submit" class="bg-red-50 text-red-600 px-4 py-2 rounded-xl text-[10px] font-black hover:bg-red-600 hover:text-white transition shadow-sm">
                                        Reject
                                    </button>
                                </form>
                            @else
                                <span class="text-[10px] font-black text-gray-300 uppercase tracking-widest italic">Decision Finalized</span>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-8 py-20 text-center">
                        <div class="text-4xl mb-4 opacity-20">🩸</div>
                        <p class="text-gray-400 font-bold uppercase tracking-widest text-xs">No blood requests matching filters.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-8">{{ $requests->withQueryString()->links() }}</div>
@endsection
