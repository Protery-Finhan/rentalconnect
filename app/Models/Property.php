<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Property extends Model
{
    protected $fillable = [
        'user_id',
        'area_id',
        'title',
        'description',
        'property_type',
        'rent_amount',
        'rent_period',
        'bedrooms',
        'bathrooms',
        'size',
        'address',
        'latitude',
        'longitude',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'rent_amount' => 'decimal:2',
            'bedrooms' => 'integer',
            'bathrooms' => 'integer',
        ];
    }

    /**
     * The user who owns/posted the property.
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * The area where the property is located.
     */
    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    /**
     * Property images.
     */
    public function images(): HasMany
    {
        return $this->hasMany(PropertyImage::class);
    }
    public function reviews(): HasMany
{
    return $this->hasMany(Review::class);
}
/**
 * Users who favorited this property.
 */
public function favorites(): HasMany
{
    return $this->hasMany(Favorite::class);
}
/**

/**
 * Inquiries received for this property.
 */
public function inquiries(): HasMany
{
    return $this->hasMany(Inquiry::class);
}
    /**
     * Only published properties.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    /**
     * Properties awaiting admin review.
     */
    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }

    /**
     * Draft properties.
     */
    public function scopeDraft(Builder $query): Builder
    {
        return $query->where('status', 'draft');
    }

    /**
     * Rented properties.
     */
    public function scopeRented(Builder $query): Builder
    {
        return $query->where('status', 'rented');
    }

    /**
     * Rejected properties.
     */
    public function scopeRejected(Builder $query): Builder
    {
        return $query->where('status', 'rejected');
    }

    /**
     * Inactive properties.
     */
    public function scopeInactive(Builder $query): Builder
    {
        return $query->where('status', 'inactive');
    }
}