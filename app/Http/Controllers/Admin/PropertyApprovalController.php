<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PropertyApprovalController extends Controller
{
    /**
     * Properties waiting for administrative review.
     */
    public function index(): View
    {
        $properties = Property::with([
            'owner',
            'area.ward.district.region',
            'images',
        ])
            ->whereIn(
                'status',
                ['pending', 'rejected']
            )
            ->latest()
            ->paginate(15);

        return view(
            'admin.properties.index',
            compact('properties')
        );
    }

    /**
     * Approve/reject/deactivate property.
     */
    public function update(
        Request $request,
        Property $property
    ): RedirectResponse {
        abort_unless(
            auth()->user()?->hasRole('admin'),
            403
        );

        $data = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'published',
                    'rejected',
                    'inactive',
                ]),
            ],
        ]);

        $property->update([
            'status' => $data['status'],
        ]);

        $message = match ($data['status']) {
            'published' =>
                'Property approved and published.',

            'rejected' =>
                'Property rejected.',

            'inactive' =>
                'Property deactivated.',
        };

        return back()->with(
            'success',
            $message
        );
    }
}