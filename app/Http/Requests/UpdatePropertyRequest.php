<?php

namespace App\Http\Requests;

// use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePropertyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_featured' => $this->boolean('is_featured'),
        ]);
    }

    public function rules(): array
    {
        return [
            'property_type_id' => ['required', 'integer', Rule::exists('property_types', 'id')],
            'title' => ['required', 'string', 'min:5', 'max:180'],
            'listing_type' => ['required', 'string', Rule::in(['sale', 'rent'])],
            'status' => ['required', 'string', Rule::in(['available', 'reserved', 'sold', 'rented'])],
            'price' => ['required', 'numeric', 'gt:0', 'max:9999999999.99'],
            'city' => ['required', 'string', 'min:2', 'max:120'],
            'neighborhood' => ['nullable', 'string', 'max:120'],
            'address' => ['nullable', 'string', 'max:255'],
            'bedrooms' => ['required', 'integer', 'min:0', 'max:255'],
            'bathrooms' => ['required', 'integer', 'min:0', 'max:255'],
            'parking_spaces' => ['required', 'integer', 'min:0', 'max:255'],
            'area_sqm' => ['nullable', 'numeric', 'gt:0', 'max:999999.99'],
            'description' => ['nullable', 'string', 'max:5000'],
            'is_featured' => ['boolean'],
            'photos' => ['nullable', 'array', 'max:10'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }
}
