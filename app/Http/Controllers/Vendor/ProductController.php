<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\CreateRequest;
use App\Http\Requests\Product\DeleteRequest;
use App\Http\Requests\Product\UpdateRequest;
use App\Models\Product;
use App\Services\Product\CreateService;
use App\Services\Product\DeleteService;
use App\Services\Product\UpdateService;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::where('user_id', auth()->id())->get();
        return view('vendor.products.index', compact('products'));
    }

    public function create()
    {
        return view('vendor.products.create');
    }

    public function store(CreateRequest $request, CreateService $service)
    {
        $service->execute($request->validated());
        return redirect()->route('vendor.products.index')->with('success', 'Product submitted for approval.');
    }

    public function edit(Product $product)
    {
        $product = $product->where('user_id', auth()->id())->firstOrFail();
        return view('vendor.products.edit', compact('product'));
    }

    public function update(UpdateRequest $request, Product $product, UpdateService $service)
    {
        $service->execute($product, $request->validated());
        return redirect()->route('vendor.products.index')->with('success', 'Product updated.');
    }

    public function destroy(DeleteRequest $request, Product $product, DeleteService $service)
    {
        $service->execute($product);
        return back()->with('success', 'Product deleted.');
    }
}
