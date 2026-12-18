@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold mb-6">
    Property Dashboard
</h1>

<div class="grid md:grid-cols-5 gap-4">

    @foreach($stats as $label => $value)

        <div class="bg-white p-5 rounded-lg shadow">

            <p class="text-gray-500 capitalize">
                {{ str_replace('_', ' ', $label) }}
            </p>

            <p class="text-3xl font-bold mt-2">
                {{ $value }}
            </p>

        </div>

    @endforeach

</div>

<div class="mt-8 flex flex-wrap gap-3">

    <a
        href="{{ route('properties.create') }}"
        class="bg-black text-white px-5 py-3 rounded"
    >
        Add Property
    </a>

    <a
        href="{{ route('properties.mine') }}"
        class="border px-5 py-3 rounded"
    >
        My Properties
    </a>

    <a
        href="{{ route('favorites.index') }}"
        class="border px-5 py-3 rounded"
    >
        Favorites
    </a>

    <a
        href="{{ route('inquiries.index') }}"
        class="border px-5 py-3 rounded"
    >
        Inquiries
    </a>

</div>

@endsection