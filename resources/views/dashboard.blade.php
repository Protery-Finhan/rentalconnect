@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

    <div class="mb-10">

  
        <h1 class="text-3xl font-extrabold text-slate-900 mt-1">
            Welcome back, {{ auth()->user()->first_name }}
        </h1>

    </div>


    {{-- Tenant --}}
    @if(auth()->user()->hasRole('tenant'))

        <div class="grid md:grid-cols-3 gap-6">

            <a href="{{ route('home') }}"
               class="bg-white border border-slate-200 rounded-2xl p-7 shadow-sm hover:shadow-lg hover:-translate-y-1">

                <div class="w-12 h-12 rounded-xl bg-indigo-50 flex items-center justify-center">
                    <span class="text-indigo-600 text-xl">⌂</span>
                </div>

                <h2 class="font-bold text-xl mt-5">
                    Find Properties
                </h2>

                <p class="text-slate-500 mt-2">
                    Browse available rooms, apartments and houses.
                </p>

                <span class="block mt-5 text-indigo-600 font-semibold">
                    Explore →
                </span>

            </a>


            <a href="{{ route('favorites.index') }}"
               class="bg-white border border-slate-200 rounded-2xl p-7 shadow-sm hover:shadow-lg hover:-translate-y-1">

                <div class="w-12 h-12 rounded-xl bg-rose-50 flex items-center justify-center">
                    <span class="text-rose-600 text-xl">♥</span>
                </div>

                <h2 class="font-bold text-xl mt-5">
                    Favorites
                </h2>

                <p class="text-slate-500 mt-2">
                    View properties you have saved.
                </p>

                <span class="block mt-5 text-indigo-600 font-semibold">
                    View Favorites →
                </span>

            </a>


            <a href="{{ route('inquiries.index') }}"
               class="bg-white border border-slate-200 rounded-2xl p-7 shadow-sm hover:shadow-lg hover:-translate-y-1">

                <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center">
                    <span class="text-emerald-600 text-xl">?</span>
                </div>

                <h2 class="font-bold text-xl mt-5">
                    My Inquiries
                </h2>

                <p class="text-slate-500 mt-2">
                    Track inquiries you have sent.
                </p>

                <span class="block mt-5 text-indigo-600 font-semibold">
                    Manage Inquiries →
                </span>

            </a>

        </div>


    {{-- Agent / Landlord --}}
    @elseif(auth()->user()->hasRole(['agent', 'landlord']))

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">

            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                <p class="text-sm text-slate-500">
                    My Properties
                </p>

                <p class="text-3xl font-extrabold text-slate-900 mt-2">
                    {{ $stats['properties'] }}
                </p>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                <p class="text-sm text-slate-500">
                    Published
                </p>

                <p class="text-3xl font-extrabold text-emerald-600 mt-2">
                    {{ $stats['published'] }}
                </p>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                <p class="text-sm text-slate-500">
                    Pending Approval
                </p>

                <p class="text-3xl font-extrabold text-amber-600 mt-2">
                    {{ $stats['pending'] }}
                </p>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                <p class="text-sm text-slate-500">
                    Views
                </p>

                <p class="text-3xl font-extrabold text-indigo-600 mt-2">
                    {{ $stats['views'] }}
                </p>
            </div>

        </div>


        <div class="grid md:grid-cols-2 gap-6 mt-8">

            <a href="{{ route('properties.mine') }}"
               class="bg-indigo-600 text-white rounded-2xl p-7 shadow-lg hover:bg-indigo-700">

                <h2 class="text-2xl font-bold">
                    Manage My Properties
                </h2>

                <p class="text-indigo-100 mt-2">
                    Add, edit and monitor your rental properties.
                </p>

                <span class="inline-block mt-5 font-semibold">
                    Open Properties →
                </span>

            </a>


            <a href="{{ route('properties.create') }}"
               class="bg-white border border-slate-200 rounded-2xl p-7 shadow-sm hover:shadow-lg">

                <h2 class="text-2xl font-bold text-slate-900">
                    Add New Property
                </h2>

                <p class="text-slate-500 mt-2">
                    Submit a new property for admin approval.
                </p>

                <span class="inline-block mt-5 text-indigo-600 font-semibold">
                    Add Property →
                </span>

            </a>

        </div>


    {{-- Admin --}}
    @elseif(auth()->user()->hasRole('admin'))

        <div class="bg-gradient-to-r from-slate-900 to-indigo-900 rounded-2xl p-8 text-white shadow-xl">

            <p class="text-indigo-200 text-sm uppercase font-semibold">
                Administration
            </p>

            <h2 class="text-3xl font-extrabold mt-2">
                Platform Dashboard
            </h2>

            <p class="text-slate-300 mt-2">
                Manage properties, users and the RentalConnect platform.
            </p>

            <a href="{{ route('admin.properties.index') }}"
               class="inline-block mt-6 bg-white text-slate-900 px-5 py-3 rounded-xl font-semibold hover:bg-slate-100">
                Review Properties
            </a>

        </div>

    @endif

</div>

@endsection