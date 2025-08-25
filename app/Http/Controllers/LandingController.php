<?php

namespace App\Http\Controllers;

use App\Models\Product;

class LandingController extends Controller
{
    public function index()
    {
        $products = Product::approved()
            ->latest()
            ->paginate(10);

        return view('landing', compact('products'));
    }
}
