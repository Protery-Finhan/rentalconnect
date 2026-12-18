<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'RentalConnect') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-indigo-50">

    <div class="min-h-screen flex">

        {{-- Branding panel --}}
        <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-blue-700 to-indigo-800 p-12 text-white">

            <div class="max-w-lg m-auto">

                <div class="w-14 h-14 rounded-2xl bg-white/15 border border-white/20 flex items-center justify-center text-2xl font-bold">
                    R
                </div>

                <h1 class="text-5xl font-bold mt-8 leading-tight">
                    Find your next place with RentalConnect.
                </h1>

                <p class="text-blue-100 text-lg mt-6 leading-8">
                    Discover rental properties, connect with landlords and agents,
                    and manage your rental journey from one platform.
                </p>

                <div class="mt-10 space-y-4 text-blue-100">

                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center">
                            ✓
                        </span>
                        Find available properties
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center">
                            ✓
                        </span>
                        Save your favorite properties
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center">
                            ✓
                        </span>
                        Connect with property owners
                    </div>

                </div>

            </div>

        </div>


        {{-- Form --}}
        <div class="w-full lg:w-1/2 flex items-center justify-center px-5 py-12">

            <div class="w-full max-w-md">

                <a href="{{ route('home') }}"
                   class="flex items-center justify-center gap-2 mb-8">

                    <div class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center font-bold">
                        R
                    </div>

                    <div class="font-bold text-xl text-slate-900">
                        Rental<span class="text-blue-600">Connect</span>
                    </div>

                </a>


                <div class="bg-white rounded-2xl shadow-xl border border-slate-100 p-7 md:p-9">

                    {{ $slot }}

                </div>

                <p class="text-center text-xs text-slate-400 mt-6">
                    © {{ date('Y') }} RentalConnect
                </p>

            </div>

        </div>

    </div>

</body>

</html>