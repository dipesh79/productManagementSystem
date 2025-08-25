<?php

namespace App\Services\Product;

use App\Models\Product;

class UpdateService
{
    public function execute(Product $product, array $data): Product
    {
        $product->update($data);
        return $product;
    }
}
