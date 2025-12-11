<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Models\Product;
use App\Models\ProductCategory;   // 👈 agrega esta línea



class ProductController extends Controller
{
    public function index()
    {
        $rate = \App\Models\Setting::usdRate();
        $q = request('q');
        $categoryId = request('category'); // filtro opcional

        $products = Product::query()
            ->with('category')
            ->when($q, function ($qbuilder) use ($q) {
                return $qbuilder->where(function ($qq) use ($q) {
                    $qq->where('name', 'ilike', "%{$q}%")
                        ->orWhere('sku', 'ilike', "%{$q}%");
                });
            })
            ->when($categoryId, fn($qb) => $qb->where('category_id', $categoryId))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $categories = ProductCategory::orderBy('name')->get(['id', 'name']);

        return view('admin.products.index', compact('products', 'rate', 'categories', 'categoryId'));
    }

    public function create()
    {
        $rate = \App\Models\Setting::usdRate();
        $categories = ProductCategory::orderBy('name')->get(['id', 'name']);
        return view('admin.products.create', compact('rate', 'categories'));
    }

    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();
        $data['active'] = (bool)($data['active'] ?? false);
        $data['unlimited_stock'] = (bool)($data['unlimited_stock'] ?? false);
        $data['category_id'] = $request->input('category_id') ?: null; // 👈 normaliza

        if ($data['unlimited_stock']) {
            $data['stock'] = $data['stock'] ?? 0;
        }

        Product::create($data);

        return redirect()->route('admin.products.index')->with('ok', 'Producto creado.');
    }

    public function edit(Product $product)
    {
        $rate = \App\Models\Setting::usdRate();
        $categories = ProductCategory::orderBy('name')->get(['id', 'name']);
        return view('admin.products.edit', compact('product', 'rate', 'categories'));
    }
    public function update(UpdateProductRequest $request, Product $product)
    {
        $data = $request->validated();
        $data['active'] = (bool)($data['active'] ?? false);
        $data['unlimited_stock'] = (bool)($data['unlimited_stock'] ?? false);
        $data['category_id'] = $request->input('category_id') ?: null; // 👈 normaliza

        if ($data['unlimited_stock']) {
            $data['stock'] = $data['stock'] ?? $product->stock ?? 0;
        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('ok', 'Producto actualizado.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with('ok', 'Producto eliminado.');
    }
}
