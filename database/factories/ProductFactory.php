<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Support\StoreId;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id' => StoreId::next(Product::class, 'PR'),
            'category_id' => ProductCategory::factory(),
            'name' => fake()->words(3, true),
            'description' => fake()->paragraph(),
            'price' => 150000,
            'stock' => 10,
            'image' => 'assets/products/desk-lamp.jpg',
        ];
    }
}
