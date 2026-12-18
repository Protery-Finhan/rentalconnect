<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Feature extends Model
{
    protected $fillable = [
        'name',
        'description',
    ];

    public function propertyFeatures(): HasMany
    {
        return $this->hasMany(PropertyFeature::class);
    }
}