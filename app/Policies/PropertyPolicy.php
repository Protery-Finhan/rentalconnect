<?php

namespace App\Policies;

use App\Models\Property;
use App\Models\User;

class PropertyPolicy
{
    /**
     * Anyone authenticated can browse properties.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * View a property.
     *
     * Published properties:
     * - Tenant
     * - Agent
     * - Landlord
     * - Admin
     *
     * Owners can also view their own unpublished properties.
     * Admin can view everything.
     */
    public function view(User $user, Property $property): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        if ($property->status === 'published') {
            return true;
        }

        return $property->user_id === $user->id
            && $user->hasRole(['agent', 'landlord']);
    }

    /**
     * Only agents and landlords can create properties.
     *
     * TENANTS ARE NOT ALLOWED.
     */
    public function create(User $user): bool
    {
        return $user->hasRole(['agent', 'landlord']);
    }

    /**
     * Only property owners and admins can update.
     */
    public function update(User $user, Property $property): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        return $user->hasRole(['agent', 'landlord'])
            && $property->user_id === $user->id;
    }

    /**
     * Only property owners and admins can delete.
     */
    public function delete(User $user, Property $property): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        return $user->hasRole(['agent', 'landlord'])
            && $property->user_id === $user->id;
    }

    /**
     * Submit property for approval.
     */
    public function submit(User $user, Property $property): bool
    {
        return $user->hasRole(['agent', 'landlord'])
            && $property->user_id === $user->id;
    }

    /**
     * Only admin can approve.
     */
    public function approve(User $user, Property $property): bool
    {
        return $user->hasRole('admin');
    }

    /**
     * Only admin can reject.
     */
    public function reject(User $user, Property $property): bool
    {
        return $user->hasRole('admin');
    }

    /**
     * Owner/admin can mark property as rented.
     */
    public function markRented(User $user, Property $property): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        return $user->hasRole(['agent', 'landlord'])
            && $property->user_id === $user->id
            && $property->status === 'published';
    }

    /**
     * Owner/admin can deactivate.
     */
    public function deactivate(User $user, Property $property): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        return $user->hasRole(['agent', 'landlord'])
            && $property->user_id === $user->id;
    }
}