<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InquiryController extends Controller
{
    /**
     * Show inquiries relevant to the authenticated user.
     */
    public function index(): View
    {
        $user = auth()->user();

        if ($user->hasRole('tenant')) {
            $inquiries = Inquiry::with([
                'property.images',
                'property.area.ward.district.region',
            ])
                ->where(
                    'tenant_id',
                    $user->id
                )
                ->latest()
                ->paginate(15);
        } elseif ($user->hasRole(['agent', 'landlord'])) {
            $inquiries = Inquiry::with([
                'tenant',
                'property',
            ])
                ->whereHas(
                    'property',
                    fn ($query) =>
                        $query->where(
                            'user_id',
                            $user->id
                        )
                )
                ->latest()
                ->paginate(15);
        } else {
            $inquiries = Inquiry::with([
                'tenant',
                'property.owner',
            ])
                ->latest()
                ->paginate(15);
        }

        return view(
            'inquiries.index',
            compact('inquiries')
        );
    }

    /**
     * Tenant sends inquiry.
     */
    public function store(
        Request $request,
        Property $property
    ): RedirectResponse {
        $user = auth()->user();

        abort_unless(
            $user->hasRole('tenant'),
            403
        );

        abort_unless(
            $property->status === 'published',
            404
        );

        abort_unless(
            $property->user_id !== $user->id,
            403
        );

        $data = $request->validate([
            'message' => [
                'required',
                'string',
                'max:5000',
            ],
        ]);

        Inquiry::firstOrCreate(
            [
                'tenant_id' => $user->id,
                'property_id' => $property->id,
            ],
            [
                'message' => $data['message'],
                'status' => 'pending',
            ]
        );

        return back()->with(
            'success',
            'Your inquiry has been sent.'
        );
    }

    /**
     * Update inquiry status.
     */
    public function update(
        Request $request,
        Inquiry $inquiry
    ): RedirectResponse {
        $user = auth()->user();

        $data = $request->validate([
            'status' => [
                'required',
                'in:read,responded,closed',
            ],
        ]);

        /*
         * Tenant may only close their own inquiry.
         */
        if ($user->hasRole('tenant')) {
            abort_unless(
                $inquiry->tenant_id === $user->id,
                403
            );

            abort_unless(
                $data['status'] === 'closed',
                403
            );
        }

        /*
         * Agent/Landlord may manage inquiries
         * belonging to their properties.
         */
        if ($user->hasRole(['agent', 'landlord'])) {
            abort_unless(
                $inquiry->property
                    ->user_id === $user->id,
                403
            );
        }

        /*
         * Admin can manage any inquiry.
         */
        $inquiry->update([
            'status' => $data['status'],
        ]);

        return back()->with(
            'success',
            'Inquiry status updated.'
        );
    }
}