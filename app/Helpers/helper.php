<?php

if (!function_exists('generateProductCode')) {
    function generateProductCode(): string
    {
        $code = 'PRD-' . now()->year . '-' . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
        $checkForUnique = \App\Models\Product::where('code', $code)->exists();
        if ($checkForUnique) {
            return generateProductCode();
        } else {
            return $code;
        }
    }
}
