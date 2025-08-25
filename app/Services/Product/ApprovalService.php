<?php

namespace App\Services\Product;

use App\Models\Product;

class ApprovalService
{
    public function approve(Product $product): void
    {
        $product->update(['status' => 'approved']);
    }

    public function reject(Product $product): void
    {
        $product->update(['status' => 'rejected']);
    }

}
