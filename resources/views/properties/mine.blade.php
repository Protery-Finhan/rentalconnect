@extends('layouts.app')

@section('content')

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-5 mb-8">

        <div>

            <p class="text-sm font-semibold text-blue-600 uppercase tracking-wider">
                Property management
            </p>

            <h1 class="text-3xl font-bold text-slate-900 mt-1">
                My Properties
            </h1>

            <p class="text-slate-500 mt-2">
                Manage your rental property listings and approval status.
            </p>

        </div>

        <a
            href="{{ route('properties.create') }}"
            class="btn-primary px-5 py-3 rounded-xl font-semibold">
            + Add Property
        </a>

    </div>


    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">

        @forelse($properties as $property)

            <div class="bg-white rounded-2xl overflow-hidden border border-slate-100 shadow-sm">

                @php
                    $image = $property->images->first();
                @endphp

                @if($image)

                    <img
                        src="{{ asset('storage/'.$image->image_path) }}"
                        class="w-full h-52 object-cover"
                        alt="{{ $property->title }}">

                @else

                    <div class="w-full h-52 bg-slate-100 flex items-center justify-center text-slate-400">
                        No image
                    </div>

                @endif


                <div class="p-5">

                    <div class="flex items-start justify-between gap-3">

                        <h2 class="font-bold text-lg text-slate-900">
                            {{ $property->title }}
                        </h2>

                        @switch($property->status)

                            @case('published')
                                <span class="status-badge bg-green-50 text-green-700">
                                    Published
                                </span>
                                @break

                            @case('pending')
                                <span class="status-badge bg-amber-50 text-amber-700">
                                    Pending
                                </span>
                                @break

                            @case('rejected')
                                <span class="status-badge bg-red-50 text-red-700">
                                    Rejected
                                </span>
                                @break

                            @case('rented')
                                <span class="status-badge bg-purple-50 text-purple-700">
                                    Rented
                                </span>
                                @break

                            @default
                                <span class="status-badge bg-slate-100 text-slate-600">
                                    {{ ucfirst($property->status) }}
                                </span>

                        @endswitch

                    </div>


                    <p class="text-sm text-slate-500 mt-2">
                        {{ $property->area?->name }},
                        {{ $property->area?->ward?->district?->name }}
                    </p>


                    <p class="font-bold text-blue-600 text-lg mt-4">
                        TZS {{ number_format($property->rent_amount) }}
                        <span class="text-sm text-slate-400 font-normal">
                            / {{ $property->rent_period }}
                        </span>
                    </p>


                    <div class="grid grid-cols-2 gap-2 mt-5">

                        <a
                            href="{{ route('properties.show', $property) }}"
                            class="btn-secondary text-center py-2.5 rounded-lg text-sm font-semibold">
                            View
                        </a>

                        <a
                            href="{{ route('properties.edit', $property) }}"
                            class="btn-primary text-center py-2.5 rounded-lg text-sm font-semibold">
                            Edit
                        </a>

                    </div>

                </div>

            </div>

        @empty

            <div class="md:col-span-2 lg:col-span-3">

                <div class="bg-white border border-dashed border-slate-300 rounded-2xl p-16 text-center">

                    <div class="w-16 h-16 mx-auto rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-3xl">
                        +
                    </div>

                    <h2 class="text-xl font-bold mt-5">
                        No properties yet
                    </h2>

                    <p class="text-slate-500 mt-2">
                        Add your first rental property to get started.
                    </p>

                    <a
                        href="{{ route('properties.create') }}"
                        class="inline-block btn-primary px-6 py-3 rounded-xl font-semibold mt-6">
                        Add Property
                    </a>

                </div>

            </div>

        @endforelse

    </div>


    <div class="mt-8">
        {{ $properties->links() }}
    </div>

</section>

@endsection