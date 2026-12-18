<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePropertyRequest;
use App\Http\Requests\UpdatePropertyRequest;
use App\Models\Area;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PropertyController extends Controller
{
    /**
     * Display properties belonging to the authenticated
     * agent or landlord.
     *
     * TENANTS ARE NOT ALLOWED.
     */
    public function index(): View
    {
        abort_unless(
            auth()->user()?->hasRole(['agent', 'landlord', 'admin']),
            403
        );

        $properties = Property::with([
            'images',
            'area.ward.district.region',
        ])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('properties.mine', compact('properties'));
    }

    /**
     * Show property creation form.
     *
     * TENANTS ARE NOT ALLOWED.
     */
    public function create(): View
    {
        $this->authorize('create', Property::class);

        $areas = Area::with('ward.district.region')
            ->orderBy('name')
            ->get();

        return view('properties.create', compact('areas'));
    }

    /**
     * Store property.
     *
     * New properties automatically enter pending status.
     */
    public function store(
        StorePropertyRequest $request
    ): RedirectResponse {
        $this->authorize('create', Property::class);

        $data = $request->validated();

        $data['user_id'] = auth()->id();

        /*
         * Every newly submitted property must be reviewed.
         */
        $data['status'] = 'pending';

        $property = Property::create($data);

        $this->storeImages($request, $property);

        return redirect()
            ->route('properties.mine')
            ->with(
                'success',
                'Property submitted successfully and is awaiting admin approval.'
            );
    }

    /**
     * Display a property.
     */
    public function show(Property $property): View
    {
        $this->authorize('view', $property);

        $property->load([
            'owner.role',
            'area.ward.district.region',
            'images',
            'reviews.user',
        ]);

        return view('properties.show', compact('property'));
    }

    /**
     * Show property edit form.
     *
     * TENANTS ARE BLOCKED BY POLICY.
     */
    public function edit(Property $property): View
    {
        $this->authorize('update', $property);

        $areas = Area::with('ward.district.region')
            ->orderBy('name')
            ->get();

        return view(
            'properties.edit',
            compact('property', 'areas')
        );
    }

    /**
     * Update property.
     *
     * Owner edits return the property to pending.
     */
    public function update(
        UpdatePropertyRequest $request,
        Property $property
    ): RedirectResponse {
        $this->authorize('update', $property);

        $data = $request->validated();

        /*
         * Any owner modification requires another review.
         */
        $data['status'] = 'pending';

        $property->update($data);

        $this->storeImages($request, $property);

        return redirect()
            ->route('properties.mine')
            ->with(
                'success',
                'Property updated and resubmitted for admin approval.'
            );
    }

    /**
     * Delete property.
     */
    public function destroy(
        Property $property
    ): RedirectResponse {
        $this->authorize('delete', $property);

        $property->load('images');

        foreach ($property->images as $image) {
            Storage::disk('public')->delete(
                $image->image_path
            );
        }

        $property->delete();

        return redirect()
            ->route('properties.mine')
            ->with(
                'success',
                'Property deleted successfully.'
            );
    }

    /**
     * Store property images.
     */
    private function storeImages(
        StorePropertyRequest|UpdatePropertyRequest $request,
        Property $property
    ): void {
        if (!$request->hasFile('images')) {
            return;
        }

        $hasPrimary = $property->images()
            ->where('is_primary', true)
            ->exists();

        $nextSortOrder =
            ((int) $property->images()->max('sort_order')) + 1;

        foreach ($request->file('images') as $file) {
            $path = $file->store(
                'properties',
                'public'
            );

            $property->images()->create([
                'image_path' => $path,
                'is_primary' => !$hasPrimary,
                'sort_order' => $nextSortOrder,
            ]);

            $hasPrimary = true;
            $nextSortOrder++;
        }
    }
}