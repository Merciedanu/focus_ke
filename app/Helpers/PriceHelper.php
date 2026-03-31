<?php

namespace App\Helpers;

use App\Models\ProductPrice;
use Illuminate\Support\Facades\Auth;

class PriceHelper
{
    public static function getPrice($product)
    {
        $user = Auth::user();
        $userType = $user ? $user->user_type : 'guest';

        // Get price based on user type
        $price = $product->prices()
            ->where('user_type', $userType)
            ->where('is_current', true)
            ->first();

        // If no price for user type, get student price as default
        if (!$price) {
            $price = $product->prices()
                ->where('user_type', 'student')
                ->where('is_current', true)
                ->first();
        }

        return $price ? $price->price : 0;
    }

    public static function getFormattedPrice($product)
    {
        return 'KES ' . number_format(self::getPrice($product), 2);
    }
}
