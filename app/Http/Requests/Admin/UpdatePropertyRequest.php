<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePropertyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Adjust based on your authorization logic
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'property_type_id' => 'required|exists:property_types,id',
            'location_id' => 'required|exists:locations,id',
            'address' => 'required|string|max:500',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'monthly_rent' => 'required|numeric|min:0',
            'deposit' => 'nullable|numeric|min:0',
            'service_charge' => 'nullable|numeric|min:0',
            'currency' => 'required|string|size:3',
            'bedrooms' => 'required|integer|min:0|max:20',
            'bathrooms' => 'required|integer|min:0|max:20',
            'area_sqft' => 'nullable|numeric|min:0',
            'furnished_status' => 'required|in:furnished,semi-furnished,unfurnished',
            'floor_number' => 'nullable|integer|min:0',
            'total_floors' => 'nullable|integer|min:1',
            'year_built' => 'nullable|integer|min:1800|max:' . (date('Y') + 5),
            'status' => 'required|in:available,rented,maintenance,draft',
            'available_from' => 'nullable|date',
            'is_featured' => 'boolean',
            'is_negotiable' => 'boolean',
            'contact_name' => 'required|string|max:255',
            'contact_phone' => 'required|string|max:20',
            'contact_email' => 'nullable|email|max:255',
            'contact_type' => 'required|in:owner,agent',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|array',
            'meta_keywords.*' => 'string|max:50',
            'amenities' => 'nullable|array',
            'amenities.*' => 'exists:amenities,id',
            'new_images' => 'nullable|array|max:20',
            'new_images.*' => 'image|mimes:jpeg,png,jpg,webp|max:5120', // 5MB max
            'remove_images' => 'nullable|array',
            'remove_images.*' => 'exists:property_images,id',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'property_type_id.required' => 'Please select a property type.',
            'location_id.required' => 'Please select a location.',
            'monthly_rent.required' => 'Monthly rent is required.',
            'contact_name.required' => 'Contact name is required.',
            'contact_phone.required' => 'Contact phone is required.',
            'new_images.*.image' => 'Each file must be an image.',
            'new_images.*.max' => 'Each image must not exceed 5MB.',
        ];
    }
}
