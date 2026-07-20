@extends('layouts.app')
@section('title', 'Blood Vault — E-Blood')
@section('page-title', 'Blood Vault')
@section('page-subtitle', 'Save for the future. Protect your family.')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    {{-- Left: Vault Status --}}
    <div class="lg:col-span-1">
        <div class="bg-gradient-to-br from-gray-900 to-red-900 rounded-[3rem] p-8 text-white shadow-2xl relative overflow-hidden">
            <div class="relative z-10">
                <div class="w-16 h-16 bg-white/10 backdrop-blur-md rounded-2xl flex items-center justify-center text-2xl mb-6 border border-white/20">
                    <i class="fa-solid fa-vault text-red-400"></i>
                </div>
                <h2 class="text-2xl font-black mb-2">Your Blood Credits</h2>
                <p class="text-gray-400 text-sm mb-10 leading-relaxed">These credits represent blood units you have stored in our community pool for your family's future needs.</p>
                
                <div class="flex items-baseline gap-2">
                    <span class="text-7xl font-black text-white">{{ $user->blood_credits }}</span>
                    <span class="text-sm font-bold text-red-400 uppercase tracking-widest">Units</span>
                </div>
            </div>
            
            <div class="absolute -bottom-10 -right-10 opacity-10">
                <i class="fa-solid fa-droplet text-[20rem]"></i>
            </div>
        </div>

        {{-- How it works card --}}
        <div class="mt-8 bg-white rounded-3xl p-8 border border-gray-100 shadow-sm">
            <h3 class="font-black text-gray-800 mb-4 flex items-center gap-2">
                <i class="fa-solid fa-circle-info text-blue-500"></i> How the Vault Works
            </h3>
            <ul class="space-y-4 text-sm text-gray-500 leading-relaxed">
                <li class="flex gap-3">
                    <span class="text-red-500 font-bold">•</span>
                    <span><strong>1 Donation = 1 Credit</strong>: Donate to the general community bank to earn credits.</span>
                </li>
                <li class="flex gap-3">
                    <span class="text-red-500 font-bold">•</span>
                    <span><strong>Family Protection</strong>: Redeem credits instantly for yourself or family members.</span>
                </li>
                <li class="flex gap-3">
                    <span class="text-red-500 font-bold">•</span>
                    <span><strong>Zero Wait Time</strong>: Requests from the vault are prioritized and automatically fulfilled.</span>
                </li>
            </ul>
        </div>
    </div>

    {{-- Right: Actions --}}
    <div class="lg:col-span-2 space-y-8">
        {{-- Action 1: Donate to Bank --}}
        <div class="bg-white rounded-[3rem] p-8 border border-gray-100 shadow-sm group hover:border-red-200 transition-all">
            <div class="flex flex-col md:flex-row items-center gap-8">
                <div class="w-24 h-24 bg-red-50 rounded-[2rem] flex items-center justify-center text-4xl text-red-600 group-hover:scale-110 transition-transform">
                    <i class="fa-solid fa-hand-holding-heart"></i>
                </div>
                <div class="flex-1 text-center md:text-left">
                    <h3 class="text-2xl font-black text-gray-800 mb-2">Deposit to Vault</h3>
                    <p class="text-gray-500 text-sm mb-6">Donate a unit of blood to the community bank today to earn a life-saving credit for the future.</p>
                    
                    @if($user->isEligibleToDonate())
                        <form action="{{ route('user.vault.donate') }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-red-600 text-white px-8 py-4 rounded-2xl font-black shadow-lg shadow-red-500/20 hover:bg-red-700 transition">
                                Donate to Bank Now
                            </button>
                        </form>
                    @else
                        <div class="inline-flex items-center gap-2 bg-yellow-50 text-yellow-700 px-6 py-3 rounded-2xl font-bold text-sm">
                            <i class="fa-solid fa-clock"></i> {{ $user->eligibilityMessage() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Action 2: Redeem from Vault --}}
        <div class="bg-white rounded-[3rem] p-8 border border-gray-100 shadow-sm">
            <h3 class="text-2xl font-black text-gray-800 mb-6">Redeem Credits</h3>
            
            @if($user->blood_credits > 0)
                <form action="{{ route('user.vault.redeem') }}" method="POST" class="space-y-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Patient Name</label>
                            <input type="text" name="patient_name" required placeholder="Self or Family Member Name" class="w-full bg-gray-50 border-none rounded-2xl p-4 focus:ring-2 focus:ring-red-500 transition">
                        </div>
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Hospital Name</label>
                            <input type="text" name="hospital_name" required placeholder="Emergency Hospital Location" class="w-full bg-gray-50 border-none rounded-2xl p-4 focus:ring-2 focus:ring-red-500 transition">
                        </div>
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Units to Release</label>
                            <select name="units_needed" class="w-full bg-gray-50 border-none rounded-2xl p-4 focus:ring-2 focus:ring-red-500 transition">
                                @for($i = 1; $i <= $user->blood_credits; $i++)
                                    <option value="{{ $i }}">{{ $i }} Unit{{ $i > 1 ? 's' : '' }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="flex items-end">
                            <button type="submit" class="w-full bg-gray-900 text-white px-8 py-4 rounded-2xl font-black hover:bg-black transition shadow-xl">
                                Confirm Redemption
                            </button>
                        </div>
                    </div>
                </form>
            @else
                <div class="p-12 text-center bg-gray-50 rounded-[2.5rem] border-2 border-dashed border-gray-200">
                    <div class="text-5xl mb-4 opacity-20">📭</div>
                    <p class="font-bold text-gray-400 uppercase tracking-widest text-xs">No Credits Available</p>
                    <p class="text-sm text-gray-400 mt-2">Donate blood to build your safety net.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
