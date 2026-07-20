<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password — E-Blood</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center" style="background:linear-gradient(135deg,#c0392b 0%,#8e1a12 100%)">
<div class="w-full max-w-md px-4">
    <div class="text-center mb-6">
        <div class="inline-flex items-center justify-center w-14 h-14 bg-white/20 rounded-2xl text-3xl mb-3">🩸</div>
        <h1 class="text-2xl font-bold text-white">Forgot Password</h1>
    </div>
    <div class="bg-white rounded-2xl shadow-2xl p-8">
        @if(session('status'))
            <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm">{{ session('status') }}</div>
        @endif
        <p class="text-sm text-gray-500 mb-6">Enter your email and we'll send you a password reset link.</p>
        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-red-400 @error('email') border-red-400 @enderror"
                       placeholder="you@example.com">
                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="w-full py-3 bg-red-600 text-white font-semibold rounded-xl hover:bg-red-700 transition">
                Send Reset Link
            </button>
        </form>
        <p class="text-center text-sm text-gray-500 mt-4">
            <a href="{{ route('login') }}" class="text-red-600 hover:underline">← Back to login</a>
        </p>
    </div>
</div>
</body>
</html>
