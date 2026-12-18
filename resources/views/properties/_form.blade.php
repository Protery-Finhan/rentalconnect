
@php
    $inputClass = 'w-full border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition';
    $labelClass = 'block text-sm font-semibold text-slate-700 mb-2';
    $sectionClass = 'bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm';
@endphp

<!-- SECTION 1: BASIC INFORMATION -->
<div class="{{ $sectionClass }}">

    <div class="flex items-center gap-3 mb-7">
        <div class="w-11 h-11 bg-indigo-100 text-indigo-600 rounded-xl flex items-center justify-center font-bold text-lg">
            01
        </div>

        <div>
            <h2 class="text-lg font-bold text-slate-900">Basic Information</h2>
            <p class="text-sm text-slate-500">Tell us about your property.</p>
        </div>
    </div>

    <div class="grid md:grid-cols-2 gap-5">

        <div class="md:col-span-2">
            <label class="{{ $labelClass }}">Property Title *</label>

            <input
                type="text"
                name="title"
                value="{{ old('title', $property->title ?? '') }}"
                placeholder="e.g. Modern 3 Bedroom Apartment"
                class="{{ $inputClass }}"
                required
            >

            @error('title')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="{{ $labelClass }}">Property Type *</label>

            <select name="property_type" class="{{ $inputClass }}" required>
                <option value="">Select property type</option>

                @foreach(['room','apartment','house','studio','office','shop','other'] as $type)
                    <option value="{{ $type }}"
                        @selected(old('property_type', $property->property_type ?? '') === $type)>
                        {{ ucfirst($type) }}
                    </option>
                @endforeach
            </select>

            @error('property_type')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="{{ $labelClass }}">Property Size</label>

            <div class="relative">
                <input
                    type="number"
                    name="size"
                    min="0"
                    step="0.01"
                    value="{{ old('size', $property->size ?? '') }}"
                    placeholder="e.g. 120"
                    class="{{ $inputClass }}"
                >
            </div>

            <p class="text-xs text-slate-400 mt-1">Enter size in square metres (m²).</p>

            @error('size')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="md:col-span-2">
            <label class="{{ $labelClass }}">Property Description *</label>

            <textarea
                name="description"
                rows="5"
                placeholder="Describe your property, facilities, nearby services and other important features..."
                class="{{ $inputClass }}"
                required
            >{{ old('description', $property->description ?? '') }}</textarea>

            @error('description')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

    </div>
</div>


<!-- SECTION 2: LOCATION -->
<div class="{{ $sectionClass }}">

    <div class="flex items-center gap-3 mb-7">
        <div class="w-11 h-11 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center font-bold text-lg">
            02
        </div>

        <div>
            <h2 class="text-lg font-bold text-slate-900">Property Location</h2>
            <p class="text-sm text-slate-500">Where is your property located?</p>
        </div>
    </div>

    <div class="grid md:grid-cols-2 gap-5">

        <div class="md:col-span-2">
            <label class="{{ $labelClass }}">Area *</label>

            <select name="area_id" class="{{ $inputClass }}" required>
                <option value="">Select property area</option>

                @foreach($areas as $area)
                    <option value="{{ $area->id }}"
                        @selected(old('area_id', $property->area_id ?? '') == $area->id)>
                        {{ $area->name }} —
                        {{ $area->ward?->district?->name }},
                        {{ $area->ward?->district?->region?->name }}
                    </option>
                @endforeach
            </select>

            @if($areas->isEmpty())
                <p class="text-amber-600 text-sm mt-2">
                    No areas are available yet. Please populate the location data before adding a property.
                </p>
            @endif

            @error('area_id')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="md:col-span-2">
            <label class="{{ $labelClass }}">Street / Physical Address</label>

            <input
                type="text"
                name="address"
                value="{{ old('address', $property->address ?? '') }}"
                placeholder="Enter street, building or nearby landmark"
                class="{{ $inputClass }}"
            >

            @error('address')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="{{ $labelClass }}">Latitude</label>

            <input
                type="number"
                step="0.0000001"
                name="latitude"
                value="{{ old('latitude', $property->latitude ?? '') }}"
                placeholder="e.g. -6.7924"
                class="{{ $inputClass }}"
            >

            @error('latitude')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="{{ $labelClass }}">Longitude</label>

            <input
                type="number"
                step="0.0000001"
                name="longitude"
                value="{{ old('longitude', $property->longitude ?? '') }}"
                placeholder="e.g. 39.2083"
                class="{{ $inputClass }}"
            >

            @error('longitude')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

    </div>
</div>


<!-- SECTION 3: RENTAL DETAILS -->
<div class="{{ $sectionClass }}">

    <div class="flex items-center gap-3 mb-7">
        <div class="w-11 h-11 bg-amber-100 text-amber-600 rounded-xl flex items-center justify-center font-bold text-lg">
            03
        </div>

        <div>
            <h2 class="text-lg font-bold text-slate-900">Rental Details</h2>
            <p class="text-sm text-slate-500">Set your rental price and property capacity.</p>
        </div>
    </div>

    <div class="grid md:grid-cols-2 gap-5">

        <div>
            <label class="{{ $labelClass }}">Rental Amount (TZS) *</label>

            <input
                type="number"
                name="rent_amount"
                min="0"
                step="0.01"
                value="{{ old('rent_amount', $property->rent_amount ?? '') }}"
                placeholder="e.g. 500000"
                class="{{ $inputClass }}"
                required
            >

            @error('rent_amount')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="{{ $labelClass }}">Rental Period *</label>

            <select name="rent_period" class="{{ $inputClass }}" required>
                <option value="">Select rental period</option>

                @foreach(['daily','weekly','monthly','yearly'] as $period)
                    <option value="{{ $period }}"
                        @selected(old('rent_period', $property->rent_period ?? '') === $period)>
                        {{ ucfirst($period) }}
                    </option>
                @endforeach
            </select>

            @error('rent_period')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="{{ $labelClass }}">Bedrooms</label>

            <input
                type="number"
                name="bedrooms"
                min="0"
                value="{{ old('bedrooms', $property->bedrooms ?? '') }}"
                placeholder="Number of bedrooms"
                class="{{ $inputClass }}"
            >

            @error('bedrooms')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="{{ $labelClass }}">Bathrooms</label>

            <input
                type="number"
                name="bathrooms"
                min="0"
                value="{{ old('bathrooms', $property->bathrooms ?? '') }}"
                placeholder="Number of bathrooms"
                class="{{ $inputClass }}"
            >

            @error('bathrooms')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

    </div>
</div>


<!-- SECTION 4: PROPERTY IMAGES -->
<div class="{{ $sectionClass }}">

    <div class="flex items-center gap-3 mb-7">
        <div class="w-11 h-11 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center font-bold text-lg">
            04
        </div>

        <div>
            <h2 class="text-lg font-bold text-slate-900">Property Images</h2>
            <p class="text-sm text-slate-500">Show potential tenants what your property looks like.</p>
        </div>
    </div>

    <label for="property-images"
           class="block border-2 border-dashed border-slate-300 hover:border-indigo-400 bg-slate-50 hover:bg-indigo-50/50 rounded-2xl p-8 text-center cursor-pointer transition">

        <div class="w-16 h-16 bg-indigo-100 text-indigo-600 rounded-2xl flex items-center justify-center text-3xl mx-auto mb-4">
            &#128247;
        </div>

        <h3 class="font-bold text-slate-800">
            Click to upload property images
        </h3>

        <p class="text-sm text-slate-500 mt-2">
            Select multiple photos from your device.
        </p>

        <span class="inline-block mt-4 bg-indigo-600 text-white text-sm font-semibold px-5 py-2 rounded-lg">
            Choose Images
        </span>

        <p class="text-xs text-slate-400 mt-4">
            JPG, PNG or WebP · Maximum 5 MB per image
        </p>

        <input
            type="file"
            id="property-images"
            name="images[]"
            multiple
            accept="image/jpeg,image/png,image/webp"
            class="sr-only"
        >
    </label>

    <p id="image-count" class="text-sm text-indigo-600 font-medium mt-3">
        No images selected
    </p>

    @error('images')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
    @enderror

    @error('images.*')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
    @enderror

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const imageInput = document.getElementById('property-images');
        const imageCount = document.getElementById('image-count');

        if (imageInput && imageCount) {
            imageInput.addEventListener('change', function () {
                const count = this.files.length;

                imageCount.textContent = count === 0
                    ? 'No images selected'
                    : count + (count === 1
                        ? ' image selected'
                        : ' images selected');
            });
        }
    });
</script>
