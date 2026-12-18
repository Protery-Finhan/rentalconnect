<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'RentalConnect') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-50 text-slate-800 antialiased">

    {{-- Top Navigation --}}
    <header class="bg-white border-b border-slate-200 sticky top-0 z-50 shadow-sm">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="h-20 flex items-center justify-between">

                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-indigo-600 flex items-center justify-center shadow-md">
                        <span class="text-white text-xl font-bold">R</span>
                    </div>

                    <div>
                        <div class="text-xl font-extrabold text-slate-900">
                            Rental<span class="text-indigo-600">Connect</span>
                        </div>
                        <div class="text-xs text-slate-500">
                            Find your next place
                        </div>
                    </div>
                </a>

                {{-- Desktop Navigation --}}
                <div class="hidden md:flex items-center gap-2">

                    <a href="{{ route('home') }}"
                       class="px-4 py-2 rounded-lg text-sm font-medium
                       {{ request()->routeIs('home') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        Find Properties
                    </a>

                    @auth

                        @if(auth()->user()->hasRole(['agent', 'landlord']))
                            <a href="{{ route('properties.mine') }}"
                               class="px-4 py-2 rounded-lg text-sm font-medium
                               {{ request()->routeIs('properties.mine') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100' }}">
                                My Properties
                            </a>
                        @endif

                        <a href="{{ route('favorites.index') }}"
                           class="px-4 py-2 rounded-lg text-sm font-medium
                           {{ request()->routeIs('favorites.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100' }}">
                            Favorites
                        </a>

                        <a href="{{ route('inquiries.index') }}"
                           class="px-4 py-2 rounded-lg text-sm font-medium
                           {{ request()->routeIs('inquiries.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100' }}">
                            Inquiries
                        </a>

                        @if(auth()->user()->hasRole('admin'))
                            <a href="{{ route('admin.properties.index') }}"
                               class="px-4 py-2 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-100">
                                Admin
                            </a>
                        @endif

                        <a href="{{ route('dashboard') }}"
                           class="ml-2 px-5 py-2.5 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 shadow-sm">
                            Dashboard
                        </a>

                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit"
                                    class="px-4 py-2 rounded-lg text-sm font-medium text-slate-600 hover:bg-red-50 hover:text-red-600">
                                Logout
                            </button>
                        </form>

                    @else

                        <a href="{{ route('login') }}"
                           class="px-4 py-2 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-100">
                            Login
                        </a>

                        <a href="{{ route('register') }}"
                           class="px-5 py-2.5 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 shadow-sm">
                            Create Account
                        </a>

                    @endauth
                </div>
            </div>
        </nav>
    </header>


    {{-- Flash Messages --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-5">

        @if(session('success'))
            <div class="mb-5 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-green-800 shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center font-bold">
                        ✓
                    </div>

                    <span class="font-medium">
                        {{ session('success') }}
                    </span>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-red-800 shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center font-bold">
                        !
                    </div>

                    <span class="font-medium">
                        {{ session('error') }}
                    </span>
                </div>
            </div>
        @endif

    </div>


    {{-- Page Content --}}
    <main class="min-h-[calc(100vh-160px)]">
        @yield('content')
    </main>


    {{-- Footer --}}
    <footer class="bg-slate-900 text-slate-300 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

            <div class="grid md:grid-cols-3 gap-8">

                <div>
                    <div class="text-xl font-extrabold text-white mb-2">
                        Rental<span class="text-indigo-400">Connect</span>
                    </div>

                    <p class="text-sm text-slate-400 leading-6">
                        A simple and reliable platform for finding rental
                        properties and connecting tenants with property owners.
                    </p>
                </div>

                <div>
                    <h3 class="font-semibold text-white mb-3">
                        Explore
                    </h3>

                    <div class="space-y-2 text-sm">
                        <a href="{{ route('home') }}" class="block hover:text-white">
                            Find Properties
                        </a>

                        @auth
                            <a href="{{ route('favorites.index') }}" class="block hover:text-white">
                                Favorites
                            </a>

                            <a href="{{ route('inquiries.index') }}" class="block hover:text-white">
                                Inquiries
                            </a>
                        @endauth
                    </div>
                </div>

                <div>
                    <h3 class="font-semibold text-white mb-3">
                        Account
                    </h3>

                    <div class="space-y-2 text-sm">
                        @guest
                            <a href="{{ route('login') }}" class="block hover:text-white">
                                Login
                            </a>

                            <a href="{{ route('register') }}" class="block hover:text-white">
                                Create Account
                            </a>
                        @else
                            <a href="{{ route('dashboard') }}" class="block hover:text-white">
                                Dashboard
                            </a>
                        @endguest
                    </div>
                </div>

            </div>

            <div class="border-t border-slate-800 mt-8 pt-6 text-sm text-slate-500">
                © {{ date('Y') }} RentalConnect. All rights reserved.
            </div>

        </div>
    </footer>

</body>
</html>