<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Add Property
                </h2>

                <p class="text-sm text-gray-600 mt-1">
                    Add a rental property to RentalConnect.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            @if ($errors->any())
                <div class="mb-6 rounded-lg bg-red-50 border border-red-200 p-4">
                    <h3 class="font-semibold text-red-800 mb-2">
                        Please correct the following errors:
                    </h3>

                    <ul class="list-disc list-inside text-sm text-red-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('success'))
                <div class="mb-6 rounded-lg bg-green-50 border border-green-200 p-4 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow-sm rounded-xl border border-gray-200">

                <form
                    method="POST"
                    action="{{ route('landlord.properties.store') }}"
                    enctype="multipart/form-data"
                >
                    @csrf

                    <div class="p-6 sm:p-8 space-y-8">

                        {{-- BASIC INFORMATION --}}
                        <section>
                            <h3 class="text-lg font-semibold text-gray-900">
                                Property Information
                            </h3>

                            <p class="text-sm text-gray-500 mt-1">
                                Provide the basic details of the property.
                            </p>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">

                                {{-- TITLE --}}
                                <div class="md:col-span-2">
                                    <label
                                        for="title"
                                        class="block text-sm font-medium text-gray-700"
                                    >
                                        Property Title
                                    </label>

                                    <input
                                        type="text"
                                        id="title"
                                        name="title"
                                        value="{{ old('title') }}"
                                        placeholder="Example: Modern 2 Bedroom House for Rent"
                                        required
                                        maxlength="255"
                                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    >

                                    @error('title')
                                        <p class="mt-1 text-sm text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- PROPERTY TYPE --}}
                                <div>
                                    <label
                                        for="property_type"
                                        class="block text-sm font-medium text-gray-700"
                                    >
                                        Property Type
                                    </label>

                                    <select
                                        id="property_type"
                                        name="property_type"
                                        required
                                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    >
                                        <option value="">Select property type</option>

                                        @foreach([
                                            'room' => 'Room',
                                            'house' => 'House',
                                            'apartment' => 'Apartment',
                                            'studio' => 'Studio',
                                            'office' => 'Office',
                                            'shop' => 'Shop',
                                            'other' => 'Other',
                                        ] as $value => $label)

                                            <option
                                                value="{{ $value }}"
                                                @selected(old('property_type') === $value)
                                            >
                                                {{ $label }}
                                            </option>

                                        @endforeach
                                    </select>

                                    @error('property_type')
                                        <p class="mt-1 text-sm text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- RENT PERIOD --}}
                                <div>
                                    <label
                                        for="rent_period"
                                        class="block text-sm font-medium text-gray-700"
                                    >
                                        Rent Period
                                    </label>

                                    <select
                                        id="rent_period"
                                        name="rent_period"
                                        required
                                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    >
                                        <option value="">Select rent period</option>

                                        @foreach([
                                            'daily' => 'Daily',
                                            'weekly' => 'Weekly',
                                            'monthly' => 'Monthly',
                                            'yearly' => 'Yearly',
                                        ] as $value => $label)

                                            <option
                                                value="{{ $value }}"
                                                @selected(old('rent_period', 'monthly') === $value)
                                            >
                                                {{ $label }}
                                            </option>

                                        @endforeach
                                    </select>

                                    @error('rent_period')
                                        <p class="mt-1 text-sm text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- RENT --}}
                                <div>
                                    <label
                                        for="rent_amount"
                                        class="block text-sm font-medium text-gray-700"
                                    >
                                        Rent Amount (TZS)
                                    </label>

                                    <input
                                        type="number"
                                        id="rent_amount"
                                        name="rent_amount"
                                        value="{{ old('rent_amount') }}"
                                        min="0"
                                        step="0.01"
                                        placeholder="Example: 500000"
                                        required
                                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    >

                                    @error('rent_amount')
                                        <p class="mt-1 text-sm text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- BEDROOMS --}}
                                <div>
                                    <label
                                        for="bedrooms"
                                        class="block text-sm font-medium text-gray-700"
                                    >
                                        Bedrooms
                                    </label>

                                    <input
                                        type="number"
                                        id="bedrooms"
                                        name="bedrooms"
                                        value="{{ old('bedrooms') }}"
                                        min="0"
                                        max="100"
                                        placeholder="Example: 2"
                                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    >

                                    @error('bedrooms')
                                        <p class="mt-1 text-sm text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- BATHROOMS --}}
                                <div>
                                    <label
                                        for="bathrooms"
                                        class="block text-sm font-medium text-gray-700"
                                    >
                                        Bathrooms
                                    </label>

                                    <input
                                        type="number"
                                        id="bathrooms"
                                        name="bathrooms"
                                        value="{{ old('bathrooms') }}"
                                        min="0"
                                        max="100"
                                        placeholder="Example: 2"
                                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    >

                                    @error('bathrooms')
                                        <p class="mt-1 text-sm text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- SIZE --}}
                                <div>
                                    <label
                                        for="size"
                                        class="block text-sm font-medium text-gray-700"
                                    >
                                        Property Size (m²)
                                    </label>

                                    <input
                                        type="number"
                                        id="size"
                                        name="size"
                                        value="{{ old('size') }}"
                                        min="0"
                                        step="0.01"
                                        placeholder="Example: 120"
                                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    >

                                    @error('size')
                                        <p class="mt-1 text-sm text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                            </div>
                        </section>


                        {{-- LOCATION --}}
                        <section class="border-t border-gray-200 pt-8">

                            <h3 class="text-lg font-semibold text-gray-900">
                                Property Location
                            </h3>

                            <p class="text-sm text-gray-500 mt-1">
                                Select the exact Tanzania location of the property.
                            </p>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">

                                {{-- AREA --}}
                                <div class="md:col-span-2">

                                    <label
                                        for="area_id"
                                        class="block text-sm font-medium text-gray-700"
                                    >
                                        Area / Village / Mtaa
                                    </label>

                                    <select
                                        id="area_id"
                                        name="area_id"
                                        required
                                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    >
                                        <option value="">
                                            Select Area
                                        </option>

                                        @foreach($areas as $area)

                                            <option
                                                value="{{ $area->id }}"
                                                @selected(old('area_id') == $area->id)
                                            >
                                                {{ $area->name }}
                                                -
                                                {{ $area->ward->name }}
                                                -
                                                {{ $area->ward->district->name }}
                                                -
                                                {{ $area->ward->district->region->name }}
                                            </option>

                                        @endforeach
                                    </select>

                                    @error('area_id')
                                        <p class="mt-1 text-sm text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                </div>

                                {{-- ADDRESS --}}
                                <div class="md:col-span-2">

                                    <label
                                        for="address"
                                        class="block text-sm font-medium text-gray-700"
                                    >
                                        Physical Address
                                    </label>

                                    <input
                                        type="text"
                                        id="address"
                                        name="address"
                                        value="{{ old('address') }}"
                                        maxlength="255"
                                        placeholder="Example: Plot 25, Mbezi Beach"
                                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    >

                                    @error('address')
                                        <p class="mt-1 text-sm text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                </div>

                                {{-- LATITUDE --}}
                                <div>

                                    <label
                                        for="latitude"
                                        class="block text-sm font-medium text-gray-700"
                                    >
                                        Latitude
                                    </label>

                                    <input
                                        type="number"
                                        id="latitude"
                                        name="latitude"
                                        value="{{ old('latitude') }}"
                                        step="0.0000001"
                                        min="-90"
                                        max="90"
                                        placeholder="Optional"
                                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    >

                                    @error('latitude')
                                        <p class="mt-1 text-sm text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                </div>

                                {{-- LONGITUDE --}}
                                <div>

                                    <label
                                        for="longitude"
                                        class="block text-sm font-medium text-gray-700"
                                    >
                                        Longitude
                                    </label>

                                    <input
                                        type="number"
                                        id="longitude"
                                        name="longitude"
                                        value="{{ old('longitude') }}"
                                        step="0.0000001"
                                        min="-180"
                                        max="180"
                                        placeholder="Optional"
                                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    >

                                    @error('longitude')
                                        <p class="mt-1 text-sm text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                </div>

                            </div>
                        </section>


                        {{-- DESCRIPTION --}}
                        <section class="border-t border-gray-200 pt-8">

                            <h3 class="text-lg font-semibold text-gray-900">
                                Property Description
                            </h3>

                            <div class="mt-6">

                                <label
                                    for="description"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Description
                                </label>

                                <textarea
                                    id="description"
                                    name="description"
                                    rows="6"
                                    maxlength="5000"
                                    placeholder="Describe the property, nearby facilities, security, parking, water availability, electricity, and other important information."
                                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                >{{ old('description') }}</textarea>

                                @error('description')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                        </section>


                        {{-- IMAGES --}}
                        <section class="border-t border-gray-200 pt-8">

                            <h3 class="text-lg font-semibold text-gray-900">
                                Property Images
                            </h3>

                            <p class="text-sm text-gray-500 mt-1">
                                Upload clear photos of the property. You can select multiple images.
                            </p>

                            <div class="mt-6">

                                <label
                                    for="images"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Upload Images
                                </label>

                                <input
                                    type="file"
                                    id="images"
                                    name="images[]"
                                    multiple
                                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                    class="mt-2 block w-full text-sm text-gray-700 border border-gray-300 rounded-lg cursor-pointer bg-gray-50"
                                >

                                <p class="mt-2 text-xs text-gray-500">
                                    Maximum 10 images. JPG, JPEG, PNG or WEBP. Maximum 5 MB per image.
                                </p>

                                @error('images')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                                @error('images.*')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                        </section>


                        {{-- SUBMIT --}}
                        <section class="border-t border-gray-200 pt-8">

                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                                <div>
                                    <p class="text-sm font-medium text-gray-900">
                                        Ready to submit?
                                    </p>

                                    <p class="text-sm text-gray-500">
                                        Your property will be submitted for review before it becomes visible to tenants.
                                    </p>
                                </div>

                                <div class="flex items-center gap-3">

                                    <a
                                        href="{{ route('landlord.properties.index') }}"
                                        class="inline-flex items-center px-5 py-2.5 bg-gray-100 border border-gray-300 rounded-lg font-medium text-sm text-gray-700 hover:bg-gray-200"
                                    >
                                        Cancel
                                    </a>

                                    <button
                                        type="submit"
                                        class="inline-flex items-center px-6 py-2.5 bg-indigo-600 border border-transparent rounded-lg font-semibold text-sm text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                                    >
                                        Submit Property
                                    </button>

                                </div>

                            </div>

                        </section>

                    </div>

                </form>

            </div>

        </div>
    </div>
</x-app-layout>