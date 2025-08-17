<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isVendor();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        $productId = $this->route('product')?->id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:10'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'category_id' => ['required', 'exists:categories,id'],
            'price' => ['required', 'numeric', 'min:0.01', 'max:999999.99'],
            'compare_price' => ['nullable', 'numeric', 'min:0.01', 'max:999999.99', 'gt:price'],
            'sku' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('products', 'sku')->ignore($productId),
            ],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'track_inventory' => ['boolean'],
            'weight' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
            'dimensions' => ['nullable', 'string', 'max:100'],
            'images' => ['nullable', 'array', 'max:10'],
            'images.*' => [
                'image',
                'mimes:jpeg,jpg,png,gif,webp',
                'max:5120', // 5MB max per image
            ],
            'attributes' => ['nullable', 'array'],
            'attributes.*.name' => ['required_with:attributes', 'string', 'max:100'],
            'attributes.*.value' => ['required_with:attributes', 'string', 'max:255'],
            'is_featured' => ['boolean'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Product name is required.',
            'name.max' => 'Product name cannot exceed 255 characters.',
            'description.required' => 'Product description is required.',
            'description.min' => 'Product description must be at least 10 characters.',
            'category_id.required' => 'Please select a product category.',
            'category_id.exists' => 'Selected category is invalid.',
            'price.required' => 'Product price is required.',
            'price.numeric' => 'Product price must be a valid number.',
            'price.min' => 'Product price must be at least ₱0.01.',
            'price.max' => 'Product price cannot exceed ₱999,999.99.',
            'compare_price.gt' => 'Compare price must be greater than the regular price.',
            'sku.unique' => 'This SKU is already in use. Please choose a different one.',
            'stock_quantity.required' => 'Stock quantity is required.',
            'stock_quantity.integer' => 'Stock quantity must be a whole number.',
            'stock_quantity.min' => 'Stock quantity cannot be negative.',
            'weight.numeric' => 'Weight must be a valid number.',
            'weight.min' => 'Weight cannot be negative.',
            'images.max' => 'You can upload a maximum of 10 images.',
            'images.*.image' => 'All uploaded files must be images.',
            'images.*.mimes' => 'Images must be in JPEG, JPG, PNG, GIF, or WebP format.',
            'images.*.max' => 'Each image must not exceed 5MB in size.',
            'attributes.*.name.required_with' => 'Attribute name is required.',
            'attributes.*.value.required_with' => 'Attribute value is required.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'category_id' => 'category',
            'stock_quantity' => 'stock quantity',
            'compare_price' => 'compare price',
            'short_description' => 'short description',
            'track_inventory' => 'track inventory',
            'is_featured' => 'featured product',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Convert boolean fields
        $this->merge([
            'track_inventory' => $this->boolean('track_inventory', true),
            'is_featured' => $this->boolean('is_featured', false),
        ]);

        // Clean up price fields
        if ($this->has('price')) {
            $this->merge([
                'price' => (float) str_replace(',', '', $this->price),
            ]);
        }

        if ($this->has('compare_price') && !empty($this->compare_price)) {
            $this->merge([
                'compare_price' => (float) str_replace(',', '', $this->compare_price),
            ]);
        }

        // Clean up weight
        if ($this->has('weight') && !empty($this->weight)) {
            $this->merge([
                'weight' => (float) str_replace(',', '', $this->weight),
            ]);
        }

        // Filter out empty attributes
        if ($this->has('attributes')) {
            $attributes = array_filter($this->attributes, function ($attr) {
                return !empty($attr['name']) && !empty($attr['value']);
            });
            $this->merge(['attributes' => array_values($attributes)]);
        }
    }
}
