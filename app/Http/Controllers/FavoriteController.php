<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FavoriteController extends Controller
{
    public function index(): View
    {
        $favorites = Favorite::with([
            'property.images',
            'property.area.ward.district.region',
        ])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(12);

        return view(
            'favorites.index',
            compact('favorites')
        );
    }

    public function store(
        Property $property
    ): RedirectResponse {
        abort_unless(
            $property->status === 'published',
            404
        );

        Favorite::firstOrCreate([
            'user_id' => auth()->id(),
            'property_id' => $property->id,
        ]);

        return back()->with(
            'success',
            'Property added to favorites.'
        );
    }

    public function destroy(
        Property $property
    ): RedirectResponse {
        Favorite::where(
            'user_id',
            auth()->id()
        )
            ->where(
                'property_id',
                $property->id
            )
            ->delete();

        return back()->with(
            'success',
            'Property removed from favorites.'
        );
    }
}