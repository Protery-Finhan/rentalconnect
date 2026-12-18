<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $properties = Property::with([
                'images',
                'area.ward.district.region',
            ])
            ->published()
            ->latest()
            ->paginate(12);

        $areas = Area::with('ward.district.region')
            ->orderBy('name')
            ->get();

        return view('home', compact('properties', 'areas'));
    }

    public function search(Request $request): View
    {
        $data = $request->validate([
            'q' => [
                'nullable',
                'string',
                'max:100',
            ],

            'property_type' => [
                'nullable',
                Rule::in([
                    'room',
                    'house',
                    'apartment',
                    'studio',
                    'office',
                    'shop',
                    'other',
                ]),
            ],

            'min_rent' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'max_rent' => [
                'nullable',
                'numeric',
                'min:0',
                'gte:min_rent',
            ],

            'bedrooms' => [
                'nullable',
                'integer',
                'min:0',
                'max:100',
            ],

            'area_id' => [
                'nullable',
                'integer',
                'exists:areas,id',
            ],
        ]);

        $properties = Property::with([
                'images',
                'area.ward.district.region',
            ])
            ->published()

            ->when($data['q'] ?? null, function ($query, $term) {
                $query->where(function ($subQuery) use ($term) {
                    $subQuery
                        ->where('title', 'like', "%{$term}%")
                        ->orWhere('description', 'like', "%{$term}%")
                        ->orWhere('address', 'like', "%{$term}%");
                });
            })

            ->when(
                $data['property_type'] ?? null,
                fn ($query, $value) =>
                    $query->where('property_type', $value)
            )

            ->when(
                $data['min_rent'] ?? null,
                fn ($query, $value) =>
                    $query->where('rent_amount', '>=', $value)
            )

            ->when(
                $data['max_rent'] ?? null,
                fn ($query, $value) =>
                    $query->where('rent_amount', '<=', $value)
            )

            ->when(
                isset($data['bedrooms']),
                fn ($query) =>
                    $query->where('bedrooms', '>=', $data['bedrooms'])
            )

            ->when(
                $data['area_id'] ?? null,
                fn ($query, $value) =>
                    $query->where('area_id', $value)
            )

            ->latest()
            ->paginate(12)
            ->withQueryString();

        $areas = Area::with('ward.district.region')
            ->orderBy('name')
            ->get();

        return view('properties.index', compact('properties', 'areas'));
    }
}