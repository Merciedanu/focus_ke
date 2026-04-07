<?php

namespace Database\Seeders;

use App\Models\ProductCategory;
use Illuminate\Database\Seeder;

class ProductCategorySeeder extends Seeder
{
    public function run()
    {
        // TATUA Categories
        $tatuaCategories = [
            ['name' => 'T-Shirts', 'slug' => 't-shirts', 'source' => 'tatua', 'description' => 'Cotton t-shirts with FOCUS branding', 'is_active' => true],
            ['name' => 'Hoodies', 'slug' => 'hoodies', 'source' => 'tatua', 'description' => 'Warm hoodies for cold weather', 'is_active' => true],
            ['name' => 'Caps', 'slug' => 'caps', 'source' => 'tatua', 'description' => 'Adjustable caps with logo', 'is_active' => true],
            ['name' => 'Mugs', 'slug' => 'mugs', 'source' => 'tatua', 'description' => 'Ceramic coffee mugs', 'is_active' => true],
            ['name' => 'Bags', 'slug' => 'bags', 'source' => 'tatua', 'description' => 'Backpacks and tote bags', 'is_active' => true],
            ['name' => 'Stationery', 'slug' => 'stationery', 'source' => 'tatua', 'description' => 'Notebooks, pens, and other stationery', 'is_active' => true],
        ];

        // Bookstalls Categories
        $bookstallsCategories = [
            ['name' => 'Bibles', 'slug' => 'bibles', 'source' => 'bookstalls', 'description' => 'Holy Bibles in various translations', 'is_active' => true],
            ['name' => 'Devotionals', 'slug' => 'devotionals', 'source' => 'bookstalls', 'description' => 'Daily devotion and prayer guides', 'is_active' => true],
            ['name' => 'Christian Living', 'slug' => 'christian-living', 'source' => 'bookstalls', 'description' => 'Books on Christian lifestyle', 'is_active' => true],
            ['name' => 'Theology', 'slug' => 'theology', 'source' => 'bookstalls', 'description' => 'Theological studies and commentaries', 'is_active' => true],
            ['name' => 'Children Books', 'slug' => 'children-books', 'source' => 'bookstalls', 'description' => 'Books for children', 'is_active' => true],
            ['name' => 'Gift Books', 'slug' => 'gift-books', 'source' => 'bookstalls', 'description' => 'Special edition gift books', 'is_active' => true],
        ];

        foreach ($tatuaCategories as $category) {
            ProductCategory::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }

        foreach ($bookstallsCategories as $category) {
            ProductCategory::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }

        $this->command->info('✓ Product categories seeded successfully!');
    }
}
