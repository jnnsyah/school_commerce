<?php

namespace App\Http\Requests\Products;

use Illuminate\Foundation\Http\FormRequest;

class ProductVariantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $variantId = $this->route('variant')?->id;

        return [
            'name' => 'required|string|max:255',
            'sku' => 'nullable|string|max:100|unique:product_variants,sku,' . $variantId,
            'price' => 'required|numeric|min:0',
            'stock_at' => 'required|integer|min:0',
            'variant_values' => 'nullable|array',
            'variant_values.*.option_name' => 'required|string|max:100',
            'variant_values.*.option_value' => 'required|string|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama varian wajib diisi',
            'sku.unique' => 'SKU varian sudah digunakan',
            'price.required' => 'Harga varian wajib diisi',
            'price.min' => 'Harga varian tidak boleh negatif',
            'stock_at.required' => 'Stok varian wajib diisi',
            'stock_at.min' => 'Stok varian tidak boleh negatif',
            'variant_values.*.option_name.required' => 'Nama opsi wajib diisi',
            'variant_values.*.option_value.required' => 'Value opsi wajib diisi',
        ];
    }
}