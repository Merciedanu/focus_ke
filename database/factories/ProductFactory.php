<?php

namespace Database\Factories;

use App\Models\ProductCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition()
    {
        $source = $this->faker->randomElement(['tatua', 'bookstalls']);
        $category = ProductCategory::where('source', $source)->inRandomOrder()->first();

        return [
            'category_id' => $category->id,
            'name' => $this->faker->words(3, true),
            'sku' => strtoupper($this->faker->unique()->bothify('???-#####')),
            'description' => $this->faker->paragraph(),
            'source' => $source,
            'low_stock_threshold' => $this->faker->numberBetween(5, 20),
            'is_active' => true,
        ];
    }
}
