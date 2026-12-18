@extends('layouts.app')

@section('content')

{{-- Hero --}}
<section class="bg-gradient-to-br from-indigo-700 via-indigo-600 to-violet-700 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">

        <div class="max-w-3xl">

        

            <h1 class="text-4xl md:text-6xl font-extrabold leading-tight">
                Find a place
                <span class="text-indigo-200">You'll love</span>
                to live.
            </h1>

            <p class="mt-5 text-lg md:text-xl text-indigo-100 max-w-2xl">
                Rent rooms, apartments, houses and commercial properties
                from trusted landlords and agents.
            </p>

        </div>

        {{-- Search Card --}}
        <div class="mt-10">

            <form method="GET"
                  action="{{ route('properties.search') }}"
                  class="bg-white rounded-2xl p-4 md:p-5 shadow-2xl">

                <div class="grid md:grid-cols-5 gap-3">

                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-slate-500 mb-1">
                            Search
                        </label>

                        <input
                            name="q"
                            value="{{ request('q') }}"
                            placeholder="Location, property name..."
                            class="w-full h-12 border border-slate-200 rounded-xl px-4 text-slate-800"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1">
                            Property Type
                        </label>

                        <select name="property_type"
                                class="w-full h-12 border border-slate-200 rounded-xl px-4 text-slate-700">

                            <option value="">Any type</option>
                            <option value="room">Room</option>
                            <option value="apartment">Apartment</option>
                            <option value="house">House</option>
                            <option value="studio">Studio</option>
                            <option value="office">Office</option>
                            <option value="shop">Shop</option>

                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1">
                            Max Rent
                        </label>

                        <input
                            name="max_rent"
                            type="number"
                            value="{{ request('max_rent') }}"
                            placeholder="TZS"
                            class="w-full h-12 border border-slate-200 rounded-xl px-4 text-slate-800"
                        >
                    </div>

                    <div class="flex items-end">
                        <button
                            class="w-full h-12 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-semibold shadow-lg">
                            Search Properties
                        </button>
                    </div>

                </div>

            </form>

        </div>

    </div>
</section>


{{-- Properties --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">

    <div class="flex items-end justify-between mb-8">

        <div>
            <p class="text-indigo-600 font-semibold text-sm uppercase tracking-wide">
                Explore
            </p>

            <h2 class="text-3xl font-extrabold text-slate-900 mt-1">
                Latest Properties
            </h2>

            <p class="text-slate-500 mt-2">
                Recently published rental properties.
            </p>
        </div>

    </div>


    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-7">

        @forelse($properties as $property)

            <a href="{{ route('properties.show', $property) }}"
               class="group bg-white rounded-2xl overflow-hidden border border-slate-200 shadow-sm hover:shadow-xl hover:-translate-y-1">

                {{-- Image --}}
                <div class="relative">

                    @php
                        $image = $property->images->first();
                    @endphp

                    @if($image)

                        <img
                            src="{{ asset('storage/'.$image->image_path) }}"
                            class="w-full h-60 object-cover group-hover:scale-105 transition duration-500"
                        >

                    @else

                        <div class="w-full h-60 bg-slate-100 flex items-center justify-center text-slate-400">
                            No image available
                        </div>

                    @endif

                    <div class="absolute top-4 left-4">
                        <span class="px-3 py-1 rounded-full bg-white/95 text-indigo-700 text-xs font-bold shadow">
                            {{ ucfirst($property->property_type) }}
                        </span>
                    </div>

                </div>


                {{-- Content --}}
                <div class="p-5">

                    <h2 class="font-bold text-xl text-slate-900 truncate">
                        {{ $property->title }}
                    </h2>

                    <p class="text-sm text-slate-500 mt-2">
                        {{ $property->area?->name }},
                        {{ $property->area?->ward?->district?->name }}
                    </p>

                    <div class="flex items-center justify-between mt-5">

                        <div>
                            <span class="text-lg font-extrabold text-indigo-600">
                                TZS {{ number_format($property->rent_amount) }}
                            </span>

                            <span class="text-xs text-slate-500">
                                / {{ $property->rent_period }}
                            </span>
                        </div>

                        <span class="text-indigo-600 font-semibold text-sm">
                            View →
                        </span>

                    </div>

                </div>

            </a>

        @empty

            <div class="sm:col-span-2 lg:col-span-3 bg-white border border-slate-200 rounded-2xl p-12 text-center">

                <div class="w-16 h-16 bg-indigo-50 rounded-full mx-auto flex items-center justify-center">
                    <span class="text-2xl text-indigo-600">⌂</span>
                </div>

                <h3 class="text-xl font-bold text-slate-900 mt-5">
                    No properties available
                </h3>

                <p class="text-slate-500 mt-2">
                    New rental properties will appear here once they are published.
                </p>

            </div>

        @endforelse

    </div>


    <div class="mt-10">
        {{ $properties->links() }}
    </div>

</section>

@endsection