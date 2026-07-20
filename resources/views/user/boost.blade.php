@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
    <div class="bg-white shadow sm:rounded-lg overflow-hidden border-t-4 border-yellow-400">
        <div class="px-4 py-5 sm:px-6 bg-gray-50 flex justify-between items-center">
            <div>
                <h3 class="text-lg leading-6 font-medium text-gray-900">
                    Boost Your Blood Request
                </h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">
                    Get more visibility and find a donor faster for Patient: <span class="font-bold text-gray-900">{{ $request->patient_name }}</span>
                </p>
            </div>
            <svg class="h-10 w-10 text-yellow-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>
        </div>
        
        <div class="border-t border-gray-200 px-4 py-5 sm:p-0">
            <dl class="sm:divide-y sm:divide-gray-200">
                <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Why Boost?</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                        <ul class="list-disc pl-5 space-y-1 text-gray-700">
                            <li>Your request appears at the <strong>very top</strong> of the search lists.</li>
                            <li>Shows a prominent <strong>Urgent</strong> tag.</li>
                            <li>Sends immediate SMS alerts to all matching premium donors.</li>
                        </ul>
                    </dd>
                </div>
                
                <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                    <dt class="text-sm font-medium text-gray-500">Cost</dt>
                    <dd class="mt-1 text-lg font-bold text-gray-900 sm:mt-0 sm:col-span-2">
                        ₹49 <span class="text-sm font-normal text-gray-500">for 3 Days</span>
                        @if(auth()->user()->is_premium)
                            <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Premium Member: FREE</span>
                        @endif
                    </dd>
                </div>
            </dl>
        </div>
        
        <div class="bg-gray-50 px-4 py-4 sm:px-6">
            <form action="{{ route('user.requests.processBoost', $request->id) }}" method="POST">
                @csrf
                <div class="flex justify-end space-x-3">
                    <a href="{{ route('user.requests.show', $request->id) }}" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                        Cancel
                    </a>
                    <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-yellow-500 hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500">
                        @if(auth()->user()->is_premium) Apply Free Boost @else Pay ₹49 to Boost @endif
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
