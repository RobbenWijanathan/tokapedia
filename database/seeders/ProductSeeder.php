<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'id' => 'PR001',
                'category_id' => 'CA001',
                'name' => 'Wireless Headphones',
                'description' => 'Comfortable over-ear wireless headphones for everyday listening and calls. Includes a rechargeable battery, adjustable headband and soft ear cushions.',
                'price' => 485000,
                'stock' => 24,
                'image' => 'assets/products/headphones.jpg',
            ],
            [
                'id' => 'PR002',
                'category_id' => 'CA002',
                'name' => 'Everyday Cotton Hoodie',
                'description' => 'A comfortable grey cotton-blend hoodie with a relaxed fit, ribbed cuffs and a roomy hood. Size L, suitable for casual everyday wear.',
                'price' => 225000,
                'stock' => 30,
                'image' => 'assets/products/hoodie.jpg',
            ],
            [
                'id' => 'PR003',
                'category_id' => 'CA001',
                'name' => 'Compact Wireless Keyboard',
                'description' => 'A slim wireless keyboard with a compact layout and low-profile keys. A practical addition to a home office or study desk.',
                'price' => 165000,
                'stock' => 20,
                'image' => 'assets/products/keyboard.jpg',
            ],
            [
                'id' => 'PR004',
                'category_id' => 'CA004',
                'name' => 'Adjustable Desk Lamp',
                'description' => 'A simple metal desk lamp with an adjustable shade for focused reading or studying. Finished in dark grey and supplied with a power cable.',
                'price' => 95000,
                'stock' => 18,
                'image' => 'assets/products/desk-lamp.jpg',
            ],
            [
                'id' => 'PR005',
                'category_id' => 'CA005',
                'name' => 'Spiral Notebook Set',
                'description' => 'A set of ruled spiral notebooks for class notes, planning and everyday writing. Lightweight covers and smooth paper make them easy to carry and use.',
                'price' => 125000,
                'stock' => 12,
                'image' => 'assets/products/notebook.jpg',
            ],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(['id' => $product['id']], $product);
        }
    }
}
