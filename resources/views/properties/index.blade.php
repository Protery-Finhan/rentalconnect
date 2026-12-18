@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

    <div class="mb-8">

        <p class="text-indigo-600 font-semibold text-sm uppercase tracking-wide">
            Properties
        </p>

        <h1 class="text-3xl font-extrabold text-slate-900 mt-1">
            Search Results
        </h1>

        <p class="text-slate-500 mt-2">
            Find a property that matches your needs.
        </p>

    </div>


    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-7">

        @forelse($properties as $property)

            <a href="{{ route('properties.show', $property) }}"
               class="group bg-white rounded-2xl overflow-hidden border border-slate-200 shadow-sm hover:shadow-xl hover:-translate-y-1">

                @php
                    $image = $property->images->first();
                @endphp

                @if($image)

                    <img
                        src="{{ asset('storage/'.$image->image_path) }}"
                        class="w-full h-56 object-cover group-hover:scale-105 transition duration-500"
                    >

                @else

                    <div class="w-full h-56 bg-slate-100 flex items-center justify-center text-slate-400">
                        No image available
                    </div>

                @endif

                <div class="p-5">

                    <div class="flex items-start justify-between gap-3">

                        <h2 class="font-bold text-lg text-slate-900">
                            {{ $property->title }}
                        </h2>

                        <span class="shrink-0 px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-700 text-xs font-semibold">
                            {{ ucfirst($property->property_type) }}
                        </span>

                    </div>

                    <p class="text-sm text-slate-500 mt-2">
                        {{ $property->area?->name }}
                    </p>

                    <div class="mt-5">
                        <span class="text-xl font-extrabold text-indigo-600">
                            TZS {{ number_format($property->rent_amount) }}
                        </span>

                        <span class="text-sm text-slate-500">
                            / {{ $property->rent_period }}
                        </span>
                    </div>

                </div>

            </a>

        @empty

            <div class="sm:col-span-2 lg:col-span-3 bg-white border border-slate-200 rounded-2xl p-12 text-center">

                <h3 class="text-xl font-bold text-slate-900">
                    No properties matched your search
                </h3>

                <p class="text-slate-500 mt-2">
                    Try changing your search filters.
                </p>

            </div>

        @endforelse

    </div>

    <div class="mt-10">
        {{ $properties->links() }}
    </div>

</div>

@endsection