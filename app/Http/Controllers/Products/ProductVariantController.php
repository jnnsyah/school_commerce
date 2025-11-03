<?php

namespace App\Http\Controllers\Products;

use App\Http\Controllers\Controller;
use App\Http\Requests\Products\ProductVariantRequest;
use App\Models\Products\Product;
use App\Models\Products\ProductVariant;
use App\Models\Products\ProductStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductVariantController extends Controller
{
    public function create(Product $product): View
    {
        return view('products.variants.create', compact('product'));
    }

    public function store(ProductVariantRequest $request, Product $product): RedirectResponse
    {
        $approvedStatusId = ProductStatus::where('name', 'approved')->value('id');

        ProductVariant::create([
            ...$request->validated(),
            'product_id' => $product->product_id,
            'status_id' => $approvedStatusId, // Variant auto approved jika product approved
        ]);

        return redirect()->route('products.products.show', $product)
            ->with('success', 'Varian produk berhasil ditambahkan');
    }

    public function edit(ProductVariant $variant): View
    {
        $variant->load('product');
        return view('products.variants.edit', compact('variant'));
    }

    public function update(ProductVariantRequest $request, ProductVariant $variant): RedirectResponse
    {
        $variant->update($request->validated());

        return redirect()->route('products.products.show', $variant->product)
            ->with('success', 'Varian produk berhasil diupdate');
    }

    public function destroy(ProductVariant $variant): RedirectResponse
    {
        $product = $variant->product;
        $variant->delete();

        return redirect()->route('products.products.show', $product)
            ->with('success', 'Varian produk berhasil dihapus');
    }
}