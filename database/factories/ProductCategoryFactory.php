<?php

namespace Database\Factories;

use App\Models\ProductCategory;
use App\Support\StoreId;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProductCategory>
 */
class ProductCategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id' => StoreId::next(ProductCategory::class, 'CA'),
            'name' => fake()->words(2, true),
        ];
    }
}
