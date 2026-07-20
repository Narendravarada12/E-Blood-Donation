<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'E-Blood Donation System')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <style>
        .blood-gradient { background: linear-gradient(135deg, #c0392b 0%, #8e1a12 100%); }
        .sidebar-link { @apply flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-all duration-200; }
        .sidebar-link:hover { @apply bg-white/10; }
        .sidebar-link.active { @apply bg-white/20 shadow; }
        .card { @apply bg-white rounded-2xl shadow-sm border border-gray-100 p-6; }
        .btn-primary { @apply inline-flex items-center gap-2 px-5 py-2.5 bg-red-600 text-white rounded-xl font-medium hover:bg-red-700 transition text-sm; }
        .btn-secondary { @apply inline-flex items-center gap-2 px-5 py-2.5 bg-gray-100 text-gray-700 rounded-xl font-medium hover:bg-gray-200 transition text-sm; }
        .badge-pill { @apply inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold; }
        .input { @apply w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-red-400 focus:border-transparent; }
    </style>
</head>
<body class="bg-gray-50 font-sans">

<div class="flex min-h-screen">
    {{-- Sidebar --}}
    <aside class="w-64 blood-gradient text-white flex flex-col fixed h-screen z-30">
        <div class="px-6 py-5 border-b border-white/20">
            <a href="{{ route('user.dashboard') }}" class="flex items-center gap-3">
                <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center text-lg">🩸</div>
                <div>
                    <div class="font-bold text-base leading-tight">E-Blood</div>
                    <div class="text-xs text-red-200">Donation System</div>
                </div>
            </a>
        </div>

        <nav class="flex-1 flex flex-col px-3 py-4 space-y-1 overflow-y-auto">
            <a href="{{ route('user.dashboard') }}"
               class="sidebar-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-house w-5"></i> Dashboard
            </a>
            <a href="{{ route('user.premium') }}"
               class="sidebar-link {{ request()->routeIs('user.premium') ? 'active' : '' }}">
                <i class="fa-solid fa-crown w-5 text-yellow-300"></i> Premium
            </a>
            <a href="{{ route('user.vault') }}"
               class="sidebar-link {{ request()->routeIs('user.vault') ? 'active' : '' }}">
                <i class="fa-solid fa-vault w-5 text-red-300"></i> Blood Vault
            </a>
            <a href="{{ route('user.requests') }}"
               class="sidebar-link {{ request()->routeIs('user.requests') && !request()->routeIs('user.requests.create') ? 'active' : '' }}">
                <i class="fa-solid fa-droplet w-5"></i> Blood Requests
            </a>
            <a href="{{ route('user.donors') }}"
               class="sidebar-link {{ request()->routeIs('user.donors') ? 'active' : '' }}">
                <i class="fa-solid fa-users w-5"></i> Find Donors
            </a>
            <a href="{{ route('user.requests.create') }}"
               class="sidebar-link {{ request()->routeIs('user.requests.create') ? 'active' : '' }}">
                <i class="fa-solid fa-plus w-5"></i> New Request
            </a>
            <a href="{{ route('user.donations') }}"
               class="sidebar-link {{ request()->routeIs('user.donations') ? 'active' : '' }}">
                <i class="fa-solid fa-heart-pulse w-5"></i> My Donations
            </a>
            <a href="{{ route('user.badges') }}"
               class="sidebar-link {{ request()->routeIs('user.badges') ? 'active' : '' }}">
                <i class="fa-solid fa-trophy w-5"></i> My Badges
            </a>
            <a href="{{ route('user.profile') }}"
               class="sidebar-link {{ request()->routeIs('user.profile') ? 'active' : '' }}">
                <i class="fa-solid fa-user w-5"></i> Profile
            </a>
        </nav>

        <div class="px-3 py-4 border-t border-white/20">
            <div class="flex items-center gap-3 px-3 py-2 mb-2">
                <div class="w-8 h-8 bg-white/30 rounded-full flex items-center justify-center text-sm font-bold">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-sm font-medium truncate">{{ auth()->user()->name }}</div>
                    @if(auth()->user()->is_verified)
                        <div class="text-[10px] font-bold text-green-300 uppercase flex items-center gap-1">
                            <i class="fa-solid fa-circle-check"></i> Verified
                        </div>
                    @else
                        <div class="text-[10px] font-bold text-amber-300 uppercase flex items-center gap-1">
                            <i class="fa-solid fa-clock"></i> Pending
                        </div>
                    @endif
                    <div class="text-xs text-red-200">{{ auth()->user()->blood_group }}</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="sidebar-link w-full text-red-200 hover:text-white">
                    <i class="fa-solid fa-right-from-bracket w-5"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Content --}}
    <div class="flex-1 ml-64 flex flex-col min-h-screen">
        {{-- Top Bar --}}
        <header class="bg-white border-b border-gray-100 px-8 py-4 flex items-center justify-between sticky top-0 z-20">
            <div>
                <h1 class="text-lg font-semibold text-gray-800">@yield('page-title', 'Dashboard')</h1>
                <p class="text-xs text-gray-400">@yield('page-subtitle', '')</p>
            </div>
            <div class="flex items-center gap-4">
                <span class="text-sm text-gray-500">{{ now()->format('D, d M Y') }}</span>
                @if(auth()->user()->isEligibleToDonate())
                    <span class="badge-pill bg-green-100 text-green-700">✅ Eligible to Donate</span>
                @else
                    <span class="badge-pill bg-yellow-100 text-yellow-700">⏳ {{ auth()->user()->eligibilityMessage() }}</span>
                @endif
            </div>
        </header>

        <main class="flex-1 px-8 py-6">
            {{-- Flash messages --}}
            @if(session('success'))
                <div class="mb-4 flex items-center gap-3 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm">
                    <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
                </div>
            @endif
            @if($errors->any())
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

@stack('scripts')
</body>
</html>
