@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold mb-6">
    Admin Dashboard
</h1>

<div class="grid md:grid-cols-3 gap-6">

    @foreach($stats as $label => $value)

        <div class="bg-white p-6 rounded-lg shadow">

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
        href="{{ route('admin.properties.index') }}"
        class="bg-black text-white px-5 py-3 rounded"
    >
        Review Properties
    </a>

</div>

@endsection