<?php

namespace App\Services\Product;

use App\Events\ProductCreated;
use App\Models\Product;

class CreateService
{
    public function execute(array $data): Product
    {
        $product = Product::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'code' => generateProductCode(),
            'user_id' => auth()->user()->id,
        ]);
        return $product;
    }
}
