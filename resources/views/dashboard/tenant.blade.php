@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold mb-6">
    Tenant Dashboard
</h1>

<div class="grid md:grid-cols-3 gap-6">

    <div class="bg-white p-6 rounded-lg shadow">
        <p class="text-gray-500">
            Favorites
        </p>

        <p class="text-3xl font-bold mt-2">
            {{ $stats['favorites'] }}
        </p>
    </div>

    <div class="bg-white p-6 rounded-lg shadow">
        <p class="text-gray-500">
            Inquiries
        </p>

        <p class="text-3xl font-bold mt-2">
            {{ $stats['inquiries'] }}
        </p>
    </div>

    <div class="bg-white p-6 rounded-lg shadow">
        <p class="text-gray-500">
            Pending Inquiries
        </p>

        <p class="text-3xl font-bold mt-2">
            {{ $stats['pending_inquiries'] }}
        </p>
    </div>

</div>

<div class="mt-8 flex gap-3">
    <a
        href="{{ route('home') }}"
        class="bg-black text-white px-5 py-3 rounded"
    >
        Find Properties
    </a>

    <a
        href="{{ route('favorites.index') }}"
        class="border px-5 py-3 rounded"
    >
        My Favorites
    </a>

    <a
        href="{{ route('inquiries.index') }}"
        class="border px-5 py-3 rounded"
    >
        My Inquiries
    </a>
</div>

@endsection