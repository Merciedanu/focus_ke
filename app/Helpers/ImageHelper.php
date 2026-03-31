<?php

namespace App\Helpers;

class ImageHelper
{
    public static function getProductImage($product)
    {
        if ($product->image && file_exists(public_path('storage/products/' . $product->image))) {
            return asset('storage/products/' . $product->image);
        }

        // Return default image based on product source
        if ($product->source === 'tatua') {
            return asset('images/default-tatua.jpg');
        }

        return asset('images/default-book.jpg');
    }
}
