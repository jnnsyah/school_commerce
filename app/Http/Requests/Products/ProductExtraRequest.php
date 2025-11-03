<?php

namespace App\Http\Requests\Products;

use Illuminate\Foundation\Http\FormRequest;

class ProductExtraRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $extraId = $this->route('extra')?->id;

        return [
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'max_qty' => 'required|integer|min:1|max:10',
            'stock_cache' => 'required|integer|min:0',
            'is_active' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama extra wajib diisi',
            'price.required' => 'Harga extra wajib diisi',
            'price.min' => 'Harga extra tidak boleh negatif',
            'max_qty.required' => 'Max quantity wajib diisi',
            'max_qty.min' => 'Max quantity minimal 1',
            'max_qty.max' => 'Max quantity maksimal 10',
            'stock_cache.required' => 'Stok extra wajib diisi',
            'stock_cache.min' => 'Stok extra tidak boleh negatif',
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
        ]);
    }
}