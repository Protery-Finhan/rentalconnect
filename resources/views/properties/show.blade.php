@extends('layouts.app')

@section('content')

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    {{-- Back --}}
    <a
        href="{{ url()->previous() }}"
        class="inline-flex items-center text-sm text-slate-500 hover:text-blue-600 mb-6">
        ← Back to properties
    </a>


    <div class="grid lg:grid-cols-3 gap-8">

        {{-- Main --}}
        <div class="lg:col-span-2">

            {{-- Header --}}
            <div class="mb-6">

                <div class="flex flex-wrap items-center gap-3 mb-3">

                    <span class="status-badge bg-blue-50 text-blue-700">
                        {{ ucfirst($property->property_type) }}
                    </span>

                    <span class="status-badge bg-green-50 text-green-700">
                        Available
                    </span>

                </div>

                <h1 class="text-3xl md:text-4xl font-bold text-slate-900">
                    {{ $property->title }}
                </h1>

                <p class="text-slate-500 mt-2">
                    {{ $property->area?->name }},
                    {{ $property->area?->ward?->district?->name }},
                    {{ $property->area?->ward?->district?->region?->name }}
                </p>

            </div>


            {{-- Images --}}
            <div class="grid md:grid-cols-2 gap-4">

                @forelse($property->images as $image)

                    <img
                        src="{{ asset('storage/'.$image->image_path) }}"
                        alt="{{ $property->title }}"
                        class="w-full h-72 object-cover rounded-2xl shadow-sm">

                @empty

                    <div class="md:col-span-2 h-80 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-400">
                        No images available
                    </div>

                @endforelse

            </div>


            {{-- Description --}}
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 mt-8">

                <h2 class="text-xl font-bold text-slate-900">
                    About this property
                </h2>

                <p class="mt-4 text-slate-600 leading-7 whitespace-pre-line">
                    {{ $property->description ?: 'No description provided.' }}
                </p>

            </div>


            {{-- Property details --}}
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 mt-6">

                <h2 class="text-xl font-bold mb-5">
                    Property details
                </h2>

                <div class="grid sm:grid-cols-2 gap-5">

                    <div>
                        <p class="text-sm text-slate-500">Property type</p>
                        <p class="font-semibold mt-1">
                            {{ ucfirst($property->property_type) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">Rent period</p>
                        <p class="font-semibold mt-1">
                            {{ ucfirst($property->rent_period) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">Bedrooms</p>
                        <p class="font-semibold mt-1">
                            {{ $property->bedrooms ?? 'Not specified' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">Bathrooms</p>
                        <p class="font-semibold mt-1">
                            {{ $property->bathrooms ?? 'Not specified' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">Size</p>
                        <p class="font-semibold mt-1">
                            {{ $property->size ? $property->size . ' m²' : 'Not specified' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">Address</p>
                        <p class="font-semibold mt-1">
                            {{ $property->address ?: 'Not specified' }}
                        </p>
                    </div>

                </div>

            </div>

        </div>


        {{-- Sidebar --}}
        <div>

            <div class="bg-white rounded-2xl border border-slate-100 shadow-lg p-6 sticky top-28">

                <p class="text-sm text-slate-500">
                    Monthly rent
                </p>

                <div class="mt-1">
                    <span class="text-3xl font-bold text-blue-600">
                        TZS {{ number_format($property->rent_amount) }}
                    </span>

                    <span class="text-slate-500">
                        / {{ $property->rent_period }}
                    </span>
                </div>


                <div class="border-t border-slate-100 my-6"></div>


                {{-- Owner --}}
                <div>

                    <p class="text-sm text-slate-500">
                        Listed by
                    </p>

                    <div class="flex items-center gap-3 mt-3">

                        <div class="w-11 h-11 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center font-bold">
                            {{ strtoupper(substr($property->owner->first_name, 0, 1)) }}
                        </div>

                        <div>
                            <p class="font-semibold">
                                {{ $property->owner->full_name }}
                            </p>

                            <p class="text-sm text-slate-500 capitalize">
                                {{ $property->owner->role?->name }}
                            </p>
                        </div>

                    </div>

                </div>


                @auth

                    {{-- Favorite --}}
                    <form
                        method="POST"
                        action="{{ route('favorites.store', $property) }}"
                        class="mt-6">

                        @csrf

                        <button
                            type="submit"
                            class="w-full btn-secondary border border-slate-200 py-3 rounded-xl font-semibold">
                            Add to Favorites
                        </button>

                    </form>


                    {{-- Inquiry --}}
                    @if($property->user_id !== auth()->id())

                        <form
                            method="POST"
                            action="{{ route('inquiries.store', $property) }}"
                            class="mt-3">

                            @csrf

                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Contact property owner
                            </label>

                            <textarea
                                name="message"
                                required
                                rows="5"
                                placeholder="Write your inquiry..."
                                class="w-full border-slate-200 rounded-xl focus:ring-blue-500 focus:border-blue-500"></textarea>

                            <button
                                type="submit"
                                class="w-full btn-primary py-3 rounded-xl font-semibold mt-3">
                                Send Inquiry
                            </button>

                        </form>

                    @endif

                @else

                    <a
                        href="{{ route('login') }}"
                        class="block text-center btn-primary py-3 rounded-xl font-semibold mt-6">
                        Login to Contact Owner
                    </a>

                    <a
                        href="{{ route('register') }}"
                        class="block text-center text-blue-600 font-medium mt-4">
                        Create an account

                    </a>

                @endauth

            </div>

        </div>

    </div>

</section>

@endsection