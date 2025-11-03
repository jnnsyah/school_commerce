<?php

namespace App\Http\Controllers\Products;

use App\Http\Controllers\Controller;
use App\Http\Requests\Products\ProductRequest;
use App\Models\Products\Product;
use App\Models\Products\Category;
use App\Models\Products\ProductStatus;
use App\Models\Classes\ClassModel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::with(['class', 'category', 'status', 'creator'])
            ->when($request->class_id, function($query, $classId) {
                $query->where('class_id', $classId);
            })
            ->when($request->category_id, function($query, $categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->when($request->status_id, function($query, $statusId) {
                $query->where('status_id', $statusId);
            })
            ->when($request->search, function($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('sku', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(12);

        $classes = ClassModel::all();
        $categories = Category::all();
        $statuses = ProductStatus::all();

        return view('products.products.index', compact('products', 'classes', 'categories', 'statuses'));
    }

    public function create(): View
    {
        $classes = ClassModel::all();
        $categories = Category::all();
        $pendingStatusId = ProductStatus::where('name', 'pending')->value('id');

        return view('products.products.create', compact('classes', 'categories', 'pendingStatusId'));
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $pendingStatusId = ProductStatus::where('name', 'pending')->value('id');

        $product = Product::create([
            ...$request->validated(),
            'status_id' => $pendingStatusId,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('products.products.show', $product)
            ->with('success', 'Produk berhasil dibuat dan menunggu approval');
    }

    // Ganti parameter Product $product dengan $id di semua method
    public function show($id)
    {
        $product = Product::with(['class', 'category', 'status', 'creator', 'approver', 'variants', 'images', 'extras'])
                          ->findOrFail($id);
        return view('products.products.show', compact('product'));
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        
        // Cek ownership untuk student
        if (auth()->user()->isStudent() && $product->created_by !== auth()->id()) {
            abort(403, 'Anda hanya dapat mengedit produk sendiri');
        }

        $classes = ClassModel::all();
        $categories = Category::all();

        return view('products.products.edit', compact('product', 'classes', 'categories'));
    }

    public function update(ProductRequest $request, $id)
    {
        $product = Product::findOrFail($id);
        
        // Cek ownership untuk student
        if (auth()->user()->isStudent() && $product->created_by !== auth()->id()) {
            abort(403, 'Anda hanya dapat mengedit produk sendiri');
        }

        $pendingStatusId = ProductStatus::where('name', 'pending')->value('id');
        
        $product->update([
            ...$request->validated(),
            'status_id' => $pendingStatusId,
            'approved_by' => null,
            'approved_at' => null,
        ]);

        return redirect()->route('products.products.show', $product->product_id)
            ->with('success', 'Produk berhasil diupdate dan menunggu approval ulang');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        
        // Cek ownership untuk student
        if (auth()->user()->isStudent() && $product->created_by !== auth()->id()) {
            abort(403, 'Anda hanya dapat menghapus produk sendiri');
        }

        $product->delete();

        return redirect()->route('products.products.index')
            ->with('success', 'Produk berhasil dihapus');
    }

    public function approvalQueue(): View
    {
        $pendingProducts = Product::with(['class', 'category', 'creator'])
            ->whereHas('status', function($query) {
                $query->where('name', 'pending');
            })
            ->latest()
            ->paginate(10);

        return view('products.products.approval-queue', compact('pendingProducts'));
    }

    public function approve($id)
    {
        $product = Product::findOrFail($id);
        $approvedStatusId = ProductStatus::where('name', 'approved')->value('id');
        
        $product->update([
            'status_id' => $approvedStatusId,
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return redirect()->route('products.products.approval-queue')
            ->with('success', 'Produk berhasil disetujui');
    }

    public function reject($id)
    {
        $product = Product::findOrFail($id);
        $rejectedStatusId = ProductStatus::where('name', 'rejected')->value('id');
        
        $product->update([
            'status_id' => $rejectedStatusId,
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return redirect()->route('products.products.approval-queue')
            ->with('success', 'Produk berhasil ditolak');
    }
}