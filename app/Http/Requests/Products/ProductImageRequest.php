<?php

namespace App\Http\Requests\Products;

use Illuminate\Foundation\Http\FormRequest;

class ProductImageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'images' => 'required|array|min:1|max:5',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_primary' => 'nullable|integer|exists:product_images,id',
        ];
    }

    public function messages(): array
    {
        return [
            'images.required' => 'Minimal 1 gambar harus diupload',
            'images.min' => 'Minimal 1 gambar harus diupload',
            'images.max' => 'Maksimal 5 gambar yang dapat diupload',
            'images.*.image' => 'File harus berupa gambar',
            'images.*.mimes' => 'Gambar harus format jpeg, png, jpg, gif, atau webp',
            'images.*.max' => 'Ukuran gambar maksimal 2MB',
            'is_primary.exists' => 'Gambar utama tidak valid',
        ];
    }
}