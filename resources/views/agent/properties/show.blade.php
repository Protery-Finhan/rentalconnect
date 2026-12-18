<x-app-layout>

    <x-slot name="header">

        <div class="flex items-center justify-between">

            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Property Details
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    View your property listing.
                </p>
            </div>

            <a
                href="{{ route('agent.properties.index') }}"
                class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700"
            >
                Back to Properties
            </a>

        </div>

    </x-slot>

    <div class="py-8">

        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-6 bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">

                {{-- Images --}}
                <div class="p-6">

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                        @forelse ($property->images as $image)

                            <div class="rounded-lg overflow-hidden bg-gray-100">

                                <img
                                    src="{{ asset('storage/' . $image->image_path) }}"
                                    alt="{{ $property->title }}"
                                    class="w-full h-64 object-cover"
                                >

                            </div>

                        @empty

                            <div class="md:col-span-3 bg-gray-100 rounded-lg h-64 flex items-center justify-center">

                                <span class="text-gray-500">
                                    No property images uploaded
                                </span>

                            </div>

                        @endforelse

                    </div>

                </div>


                {{-- Property information --}}
                <div class="border-t border-gray-200 p-6">

                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">

                        <div>

                            <h1 class="text-2xl font-bold text-gray-900">
                                {{ $property->title }}
                            </h1>

                            <p class="text-gray-500 mt-1">
                                {{ ucfirst($property->property_type) }}
                            </p>

                        </div>

                        <div>

                            @php
                                $statusClasses = [
                                    'draft' => 'bg-gray-100 text-gray-800',
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'published' => 'bg-green-100 text-green-800',
                                    'rented' => 'bg-blue-100 text-blue-800',
                                    'rejected' => 'bg-red-100 text-red-800',
                                    'inactive' => 'bg-gray-200 text-gray-700',
                                ];
                            @endphp

                            <span class="px-4 py-2 rounded-full text-sm font-semibold {{ $statusClasses[$property->status] ?? 'bg-gray-100 text-gray-800' }}">

                                {{ ucfirst($property->status) }}

                            </span>

                        </div>

                    </div>


                    {{-- Rent --}}
                    <div class="mt-8">

                        <h3 class="text-sm font-medium text-gray-500">
                            Rent
                        </h3>

                        <p class="text-2xl font-bold text-indigo-600 mt-1">

                            TZS {{ number_format($property->rent_amount, 0) }}

                            <span class="text-sm text-gray-500 font-normal">
                                / {{ $property->rent_period }}
                            </span>

                        </p>

                    </div>


                    {{-- Property facts --}}
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mt-8">

                        <div>
                            <p class="text-sm text-gray-500">
                                Bedrooms
                            </p>

                            <p class="font-semibold text-gray-900">
                                {{ $property->bedrooms ?? 'N/A' }}
                            </p>
                        </div>


                        <div>
                            <p class="text-sm text-gray-500">
                                Bathrooms
                            </p>

                            <p class="font-semibold text-gray-900">
                                {{ $property->bathrooms ?? 'N/A' }}
                            </p>
                        </div>


                        <div>
                            <p class="text-sm text-gray-500">
                                Size
                            </p>

                            <p class="font-semibold text-gray-900">

                                @if ($property->size)
                                    {{ $property->size }} m²
                                @else
                                    N/A
                                @endif

                            </p>
                        </div>


                        <div>
                            <p class="text-sm text-gray-500">
                                Property Type
                            </p>

                            <p class="font-semibold text-gray-900">
                                {{ ucfirst($property->property_type) }}
                            </p>
                        </div>

                    </div>


                    {{-- Location --}}
                    <div class="mt-8">

                        <h3 class="text-lg font-semibold text-gray-900">
                            Location
                        </h3>

                        <div class="mt-3 text-gray-600">

                            @if ($property->area)

                                <p>
                                    <strong>Area:</strong>
                                    {{ $property->area->name }}
                                </p>

                                @if ($property->area->ward)

                                    <p>
                                        <strong>Ward:</strong>
                                        {{ $property->area->ward->name }}
                                    </p>

                                @endif

                                @if ($property->area->ward && $property->area->ward->district)

                                    <p>
                                        <strong>District:</strong>
                                        {{ $property->area->ward->district->name }}
                                    </p>

                                @endif

                                @if (
                                    $property->area->ward &&
                                    $property->area->ward->district &&
                                    $property->area->ward->district->region
                                )

                                    <p>
                                        <strong>Region:</strong>
                                        {{ $property->area->ward->district->region->name }}
                                    </p>

                                @endif

                            @else

                                <p>
                                    Location not specified.
                                </p>

                            @endif

                        </div>

                    </div>


                    {{-- Address --}}
                    @if ($property->address)

                        <div class="mt-8">

                            <h3 class="text-lg font-semibold text-gray-900">
                                Address
                            </h3>

                            <p class="mt-2 text-gray-600">
                                {{ $property->address }}
                            </p>

                        </div>

                    @endif


                    {{-- Description --}}
                    <div class="mt-8">

                        <h3 class="text-lg font-semibold text-gray-900">
                            Description
                        </h3>

                        <div class="mt-2 text-gray-600 whitespace-pre-line">

                            {{ $property->description ?: 'No description provided.' }}

                        </div>

                    </div>


                    {{-- Coordinates --}}
                    @if ($property->latitude || $property->longitude)

                        <div class="mt-8">

                            <h3 class="text-lg font-semibold text-gray-900">
                                Coordinates
                            </h3>

                            <p class="mt-2 text-gray-600">

                                Latitude:
                                {{ $property->latitude ?? 'N/A' }}

                                <br>

                                Longitude:
                                {{ $property->longitude ?? 'N/A' }}

                            </p>

                        </div>

                    @endif


                    <div class="mt-8 pt-6 border-t border-gray-200 text-sm text-gray-500">

                        Listed on
                        {{ $property->created_at->format('d M Y') }}

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>