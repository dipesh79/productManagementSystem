<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\Product\ApprovalService;

class ProductController extends Controller
{

    public function index()
    {
        $products = \App\Models\Product::latest()->get();
        return view('admin.products.index', compact('products'));
    }

    public function approve(Product $product, ApprovalService $service)
    {
        $service->approve($product);
        return back()->with('success', 'Product approved.');
    }

    public function reject(Product $product, ApprovalService $service)
    {
        $service->reject($product);
        return back()->with('success', 'Product rejected.');
    }
}
