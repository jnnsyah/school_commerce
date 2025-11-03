<?php

namespace App\Http\Controllers\Products;

use App\Http\Controllers\Controller;
use App\Http\Requests\Products\CategoryRequest;
use App\Models\Products\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::withCount('products')->latest()->paginate(10);
        return view('products.categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('products.categories.create');
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        Category::create($request->validated());
        return redirect()->route('products.categories.index')
            ->with('success', 'Kategori berhasil dibuat');
    }

    public function show(Category $category): View
    {
        $category->load(['products' => function($query) {
            $query->with(['class', 'status'])->latest();
        }]);
        return view('products.categories.show', compact('category'));
    }

    public function edit(Category $category): View
    {
        return view('products.categories.edit', compact('category'));
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($request->validated());
        return redirect()->route('products.categories.index')
            ->with('success', 'Kategori berhasil diupdate');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return redirect()->back()
                ->with('error', 'Tidak dapat menghapus kategori yang memiliki produk');
        }

        $category->delete();
        return redirect()->route('products.categories.index')
            ->with('success', 'Kategori berhasil dihapus');
    }
}