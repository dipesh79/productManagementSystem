<?php

namespace App\Services\Product;

use App\Models\Product;

class DeleteService
{
    public function execute(Product $product): void
    {
        $product->delete();
    }
}
