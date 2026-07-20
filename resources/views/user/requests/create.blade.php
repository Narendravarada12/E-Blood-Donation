@extends('layouts.app')
@section('title', 'New Blood Request — E-Blood')
@section('page-title', 'New Blood Request')
@section('page-subtitle', 'Fill in the details below to submit a blood request')

@section('content')
<div class="max-w-2xl">
    <div class="card">
        <form method="POST" action="{{ route('user.requests.store') }}" class="space-y-5">
            @csrf
            <h2 class="text-base font-bold text-gray-800 pb-2 border-b border-gray-100">Patient Information</h2>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Patient Name *</label>
                    <input type="text" name="patient_name" value="{{ old('patient_name') }}" required class="input @error('patient_name') border-red-400 @enderror" placeholder="Full name">
                    @error('patient_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Contact Number *</label>
                    <input type="text" name="contact_number" value="{{ old('contact_number') }}" required class="input @error('contact_number') border-red-400 @enderror" placeholder="+91 9XXXXXXXXX">
                    @error('contact_number') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Blood Group Required *</label>
                    <select name="blood_group" required class="input @error('blood_group') border-red-400 @enderror">
                        <option value="">Select blood group</option>
                        @foreach($bloodGroups as $bg)
                            <option value="{{ $bg }}" {{ old('blood_group') == $bg ? 'selected' : '' }}>{{ $bg }}</option>
                        @endforeach
                    </select>
                    @error('blood_group') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Units Required *</label>
                    <input type="number" name="units_required" value="{{ old('units_required', 1) }}" min="1" max="10" required class="input @error('units_required') border-red-400 @enderror">
                    @error('units_required') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Urgency Level *</label>
                    <div class="grid grid-cols-3 gap-3">
                        @foreach($urgencyLevels as $level)
                            <label class="cursor-pointer">
                                <input type="radio" name="urgency_level" value="{{ $level }}" {{ old('urgency_level') == $level ? 'checked' : '' }} class="sr-only peer" required>
                                <div class="border-2 rounded-xl p-3 text-center text-sm font-medium transition peer-checked:border-red-500 peer-checked:bg-red-50
                                    {{ $level === 'critical' ? 'border-red-200 hover:border-red-400' : ($level === 'urgent' ? 'border-orange-200 hover:border-orange-400' : 'border-green-200 hover:border-green-400') }}">
                                    <div class="text-xl mb-1">{{ $level === 'critical' ? '🚨' : ($level === 'urgent' ? '⚠️' : '✅') }}</div>
                                    {{ ucfirst($level) }}
                                </div>
                            </label>
                        @endforeach
                    </div>
                    @error('urgency_level') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <h2 class="text-base font-bold text-gray-800 pb-2 border-b border-gray-100 pt-2">Hospital Details</h2>
            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Hospital Name *</label>
                    <input type="text" name="hospital_name" value="{{ old('hospital_name') }}" required class="input @error('hospital_name') border-red-400 @enderror" placeholder="e.g. Apollo Hospital">
                    @error('hospital_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Hospital Address *</label>
                    <input type="text" name="hospital_address" value="{{ old('hospital_address') }}" required class="input @error('hospital_address') border-red-400 @enderror" placeholder="Street / Area">
                    @error('hospital_address') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">City *</label>
                    <input type="text" name="city" value="{{ old('city', auth()->user()->city) }}" required class="input @error('city') border-red-400 @enderror">
                    @error('city') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">State *</label>
                    <input type="text" name="state" value="{{ old('state', auth()->user()->state) }}" required class="input @error('state') border-red-400 @enderror">
                    @error('state') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Additional Notes</label>
                    <textarea name="notes" rows="3" class="input resize-none" placeholder="Any additional information for donors...">{{ old('notes') }}</textarea>
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary">🩸 Submit Request</button>
                <a href="{{ route('user.requests') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
