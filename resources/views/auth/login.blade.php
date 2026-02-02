<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - LM Metro HRIS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-gray-900 bg-gray-50">
    <div class="min-h-screen flex">

        <div class="hidden lg:block w-1/2 relative">
            <img class="absolute inset-0 h-full w-full object-cover"
                 src="{{ asset('images/login_bg.png') }}"
                 alt="Hotel Lobby">

            <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/50 to-transparent"></div>

            <div class="absolute bottom-0 left-0 p-16 text-white">
                <h2 class="text-4xl font-bold mb-4 tracking-tight">Welcome Back</h2>
                <p class="text-lg text-gray-200 max-w-md leading-relaxed">Streamline your workforce management with the LM Metro Human Resource Information System.</p>
            </div>
        </div>

        <div class="w-full lg:w-1/2 flex items-center justify-center relative">
            <div class="max-w-md w-full px-8 py-10 bg-white shadow-xl lg:shadow-none rounded-xl lg:rounded-none m-4 lg:m-0">

                <div class="mb-10 text-center">
                    <div class="inline-block p-3 rounded-full bg-gray-50 mb-4 lg:hidden">
                        <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <h1 class="text-3xl font-bold tracking-wider text-slate-900">LM <span class="text-yellow-500">METRO</span></h1>
                    <p class="mt-2 text-gray-600">Sign in to your account</p>
                </div>

                @if (session('status'))
                    <div class="mb-6 p-4 rounded-lg bg-green-50 border border-green-200 text-sm text-green-700">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <div>
                        <label for="username" class="block text-sm font-semibold text-gray-700 mb-2">Username</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            </div>
                            <input id="username" type="text" name="username" value="{{ old('username') }}" required autofocus
                                class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 outline-none transition-all shadow-sm placeholder-gray-400 text-gray-800"
                                placeholder="Enter your username">
                        </div>
                        @error('username')
                            <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                            </div>
                            <input id="password" type="password" name="password" required autocomplete="current-password"
                                class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 outline-none transition-all shadow-sm placeholder-gray-400 text-gray-800"
                                placeholder="••••••••">
                        </div>
                        @error('password')
                            <p class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between">
                        <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                            <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-yellow-600 shadow-sm focus:ring-yellow-500 cursor-pointer" name="remember">
                            <span class="ml-2 text-sm text-gray-600 group-hover:text-gray-800 transition-colors">Remember me</span>
                        </label>

                        {{-- Removed Forgot Password link as per System Scope (Internal manual reset only) --}}
                    </div>

                    <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-bold py-3 px-4 rounded-lg shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200">
                        Sign In
                    </button>
                </form>

                <div class="mt-8 text-center">
                    <p class="text-xs text-gray-400">&copy; {{ date('Y') }} LM Metro Hotel. All rights reserved.</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
