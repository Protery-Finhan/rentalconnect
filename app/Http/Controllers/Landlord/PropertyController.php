<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePropertyRequest;
use App\Models\Area;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PropertyController extends Controller
{
    public function index(): View
    {
        $properties = Property::where('user_id', auth()->id())
            ->with(['area.ward.district.region', 'images'])
            ->latest()
            ->paginate(10);

        return view('agent.properties.index', compact('properties'));
    }

    public function create(): View
    {
        $areas = Area::with('ward.district.region')
            ->orderBy('name')
            ->get();

        return view('agent.properties.create', compact('areas'));
    }

    public function store(StorePropertyRequest $request): RedirectResponse
    {
        $property = DB::transaction(function () use ($request) {

            $property = Property::create([
                'user_id' => auth()->id(),
                'area_id' => $request->area_id,
                'title' => $request->title,
                'description' => $request->description,
                'property_type' => $request->property_type,
                'rent_amount' => $request->rent_amount,
                'rent_period' => $request->rent_period,
                'bedrooms' => $request->bedrooms,
                'bathrooms' => $request->bathrooms,
                'size' => $request->size,
                'address' => $request->address,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'status' => 'pending',
            ]);

            $this->storeImages($request, $property);

            return $property;
        });

        return redirect()
            ->route('agent.properties.show', $property)
            ->with('success', 'Property submitted successfully and is awaiting approval.');
    }

    public function show(Property $property): View
    {
        abort_unless(
            $property->user_id === auth()->id(),
            403
        );

        $property->load([
            'area.ward.district.region',
            'images',
        ]);

        return view('agent.properties.show', compact('property'));
    }

    public function edit(Property $property): View
    {
        abort_unless(
            $property->user_id === auth()->id(),
            403
        );

        $areas = Area::with('ward.district.region')
            ->orderBy('name')
            ->get();

        return view('agent.properties.edit', compact(
            'property',
            'areas'
        ));
    }

    public function update(
        StorePropertyRequest $request,
        Property $property
    ): RedirectResponse {
        abort_unless(
            $property->user_id === auth()->id(),
            403
        );

        $property->update([
            'area_id' => $request->area_id,
            'title' => $request->title,
            'description' => $request->description,
            'property_type' => $request->property_type,
            'rent_amount' => $request->rent_amount,
            'rent_period' => $request->rent_period,
            'bedrooms' => $request->bedrooms,
            'bathrooms' => $request->bathrooms,
            'size' => $request->size,
            'address' => $request->address,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        $this->storeImages($request, $property);

        return redirect()
            ->route('agent.properties.show', $property)
            ->with('success', 'Property updated successfully.');
    }

    public function destroy(Property $property): RedirectResponse
    {
        abort_unless(
            $property->user_id === auth()->id(),
            403
        );

        foreach ($property->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        $property->delete();

        return redirect()
            ->route('agent.properties.index')
            ->with('success', 'Property deleted successfully.');
    }

    private function storeImages(
        StorePropertyRequest $request,
        Property $property
    ): void {
        if (!$request->hasFile('images')) {
            return;
        }

        $existingImages = $property->images()->count();

        foreach ($request->file('images') as $index => $image) {

            $path = $image->store(
                'properties/' . $property->id,
                'public'
            );

            $property->images()->create([
                'image_path' => $path,
                'is_primary' => ($existingImages === 0 && $index === 0),
                'sort_order' => $existingImages + $index,
            ]);
        }
    }
}