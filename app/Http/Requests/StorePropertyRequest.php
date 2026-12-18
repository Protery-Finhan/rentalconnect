<?php

namespace App\Http\Requests;

use App\Models\Property;
use Illuminate\Foundation\Http\FormRequest;

class StorePropertyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Property::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'area_id' => [
                'required',
                'integer',
                'exists:areas,id',
            ],

            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'property_type' => [
                'required',
                'in:room,house,apartment,studio,office,shop,other',
            ],

            'rent_amount' => [
                'required',
                'numeric',
                'min:0',
                'max:9999999999.99',
            ],

            'rent_period' => [
                'required',
                'in:daily,weekly,monthly,yearly',
            ],

            'bedrooms' => [
                'nullable',
                'integer',
                'min:0',
                'max:100',
            ],

            'bathrooms' => [
                'nullable',
                'integer',
                'min:0',
                'max:100',
            ],

            'size' => [
                'nullable',
                'numeric',
                'min:0',
                'max:99999999.99',
            ],

            'address' => [
                'nullable',
                'string',
                'max:255',
            ],

            'latitude' => [
                'nullable',
                'numeric',
                'between:-90,90',
            ],

            'longitude' => [
                'nullable',
                'numeric',
                'between:-180,180',
            ],

            'images' => [
                'nullable',
                'array',
                'max:10',
            ],

            'images.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ];
    }
}