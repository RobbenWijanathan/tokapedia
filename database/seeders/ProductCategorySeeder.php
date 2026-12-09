<?php

namespace Database\Seeders;

use App\Models\ProductCategory;
use Illuminate\Database\Seeder;

class ProductCategorySeeder extends Seeder
{
    public function run(): void
    {
        $names = ['Electronics', 'Clothing', 'Accessories', 'Home & Living', 'Books & Stationery'];

        foreach ($names as $index => $name) {
            ProductCategory::firstOrCreate(['id' => 'CA00'.($index + 1)], ['name' => $name]);
        }
    }
}
