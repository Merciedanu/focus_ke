<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProductCategory;

class ProductCategorySeeder extends Seeder
{
    public function run()
    {
        // TATUA Categories
        $tatuaCategories = [
            ['name' => 'T-Shirts', 'source' => 'tatua', 'description' => 'Cotton t-shirts with FOCUS branding'],
            ['name' => 'Hoodies', 'source' => 'tatua', 'description' => 'Warm hoodies for cold weather'],
            ['name' => 'Caps', 'source' => 'tatua', 'description' => 'Adjustable caps with logo'],
            ['name' => 'Mugs', 'source' => 'tatua', 'description' => 'Ceramic coffee mugs'],
            ['name' => 'Bags', 'source' => 'tatua', 'description' => 'Backpacks and tote bags'],
            ['name' => 'Stationery', 'source' => 'tatua', 'description' => 'Notebooks, pens, and other stationery'],
        ];

        // Bookstalls Categories
        $bookstallsCategories = [
            ['name' => 'Bibles', 'source' => 'bookstalls', 'description' => 'Holy Bibles in various translations'],
            ['name' => 'Devotionals', 'source' => 'bookstalls', 'description' => 'Daily devotion and prayer guides'],
            ['name' => 'Christian Living', 'source' => 'bookstalls', 'description' => 'Books on Christian lifestyle'],
            ['name' => 'Theology', 'source' => 'bookstalls', 'description' => 'Theological studies and commentaries'],
            ['name' => 'Children Books', 'source' => 'bookstalls', 'description' => 'Books for children'],
            ['name' => 'Gift Books', 'source' => 'bookstalls', 'description' => 'Special edition gift books'],
        ];

        foreach ($tatuaCategories as $category) {
            ProductCategory::create($category);
        }

        foreach ($bookstallsCategories as $category) {
            ProductCategory::create($category);
        }
    }
}
