@extends('layouts.app')

@section('content')

<div class="mb-6">
    <h1 class="text-3xl font-bold">My Favorites</h1>

    <p class="text-gray-600 mt-1">
        Properties you have saved for later.
    </p>
</div>

<div class="grid md:grid-cols-3 gap-6">

@forelse($favorites as $favorite)

    @php
        $property = $favorite->property;
        $image = $property->images->first();
    @endphp

    <div class="bg-white rounded-lg shadow overflow-hidden">

        <a href="{{ route('properties.show', $property) }}">

            @if($image)

                <img
                    src="{{ asset('storage/' . $image->image_path) }}"
                    alt="{{ $property->title }}"
                    class="w-full h-52 object-cover"
                >

            @else

                <div class="w-full h-52 bg-gray-200 flex items-center justify-center">
                    No image
                </div>

            @endif

        </a>

        <div class="p-4">

            <h2 class="font-bold text-lg">
                {{ $property->title }}
            </h2>

            <p class="text-gray-600 mt-1">
                {{ $property->area?->name }},
                {{ $property->area?->ward?->district?->name }}
            </p>

            <p class="font-semibold mt-2">
                TZS {{ number_format($property->rent_amount) }}
                / {{ $property->rent_period }}
            </p>

            <div class="flex gap-2 mt-4">

                <a
                    href="{{ route('properties.show', $property) }}"
                    class="flex-1 text-center border px-3 py-2 rounded"
                >
                    View
                </a>

                <form
                    method="POST"
                    action="{{ route('favorites.destroy', $property) }}"
                    class="flex-1"
                >
                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="w-full border border-red-500 text-red-600 px-3 py-2 rounded"
                    >
                        Remove
                    </button>
                </form>

            </div>

        </div>

    </div>

@empty

    <div class="md:col-span-3 bg-white rounded-lg shadow p-8 text-center">

        <h2 class="text-xl font-semibold">
            No favorites yet
        </h2>

        <p class="text-gray-600 mt-2">
            Browse properties and save the ones you like.
        </p>

        <a
            href="{{ route('home') }}"
            class="inline-block mt-5 bg-black text-white px-5 py-3 rounded"
        >
            Browse Properties
        </a>

    </div>

@endforelse

</div>

<div class="mt-6">
    {{ $favorites->links() }}
</div>

@endsection