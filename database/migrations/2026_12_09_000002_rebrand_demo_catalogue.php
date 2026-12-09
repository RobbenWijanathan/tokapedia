<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function () {
            $products = [
                'PR001' => [
                    'old_name' => 'Miles Davis - Kind of Blue',
                    'old_image' => 'assets/products/kind-of-blue.webp',
                    'name' => 'Wireless Headphones',
                    'category_id' => 'CA001',
                    'description' => 'Comfortable over-ear wireless headphones for everyday listening and calls. Includes a rechargeable battery, adjustable headband and soft ear cushions.',
                    'image' => 'assets/products/headphones.jpg',
                ],
                'PR002' => [
                    'old_name' => '33-half Studio Tee',
                    'old_image' => 'assets/products/33half-studio-tee.png',
                    'name' => 'Everyday Cotton Hoodie',
                    'category_id' => 'CA002',
                    'description' => 'A comfortable grey cotton-blend hoodie with a relaxed fit, ribbed cuffs and a roomy hood. Size L, suitable for casual everyday wear.',
                    'image' => 'assets/products/hoodie.jpg',
                ],
                'PR003' => [
                    'old_name' => '33-half Record Tote',
                    'old_image' => 'assets/products/33half-record-tote.png',
                    'name' => 'Compact Wireless Keyboard',
                    'category_id' => 'CA001',
                    'description' => 'A slim wireless keyboard with a compact layout and low-profile keys. A practical addition to a home office or study desk.',
                    'image' => 'assets/products/keyboard.jpg',
                ],
                'PR004' => [
                    'old_name' => '33-half Keep Records Playing Poster',
                    'old_image' => 'assets/products/33half-poster.png',
                    'name' => 'Adjustable Desk Lamp',
                    'category_id' => 'CA004',
                    'description' => 'A simple metal desk lamp with an adjustable shade for focused reading or studying. Finished in dark grey and supplied with a power cable.',
                    'image' => 'assets/products/desk-lamp.jpg',
                ],
                'PR005' => [
                    'old_name' => 'Radiohead - In Rainbows',
                    'old_image' => 'assets/products/in-rainbows.webp',
                    'name' => 'Spiral Notebook Set',
                    'category_id' => 'CA005',
                    'description' => 'A set of ruled spiral notebooks for class notes, planning and everyday writing. Lightweight covers and smooth paper make them easy to carry and use.',
                    'image' => 'assets/products/notebook.jpg',
                    'price' => 125000,
                ],
            ];

            foreach ($products as $id => $product) {
                $oldName = $product['old_name'];
                $oldImage = $product['old_image'];
                unset($product['old_name'], $product['old_image']);

                $updated = DB::table('products')->where('id', $id)
                    ->where('name', $oldName)->where('image', $oldImage)->update($product);

                if ($updated) {
                    DB::table('transaction_details')->where('product_id', $id)
                        ->where('product_name', $oldName)->update(['product_name' => $product['name']]);
                }
            }

            $categories = [
                'CA001' => ['Vinyl Records', 'Electronics'],
                'CA003' => ['Bags', 'Accessories'],
                'CA004' => ['Art Prints', 'Home & Living'],
                'CA005' => ['Collectors Editions', 'Books & Stationery'],
            ];

            foreach ($categories as $id => [$oldName, $name]) {
                DB::table('categories')->where('id', $id)->where('name', $oldName)->update(['name' => $name]);
            }

            foreach ([['admin@tokapedia.test', 'studio.admin', 'admin.tokapedia'], ['member@tokapedia.test', 'raka.records', 'raka.member']] as [$email, $oldUsername, $username]) {
                if (! DB::table('accounts')->where('username', $username)->exists()) {
                    DB::table('accounts')->where('email', $email)->where('username', $oldUsername)
                        ->update(['username' => $username]);
                }
            }
        });
    }

    public function down(): void
    {
        // Keep content changes when rolling back so later edits are not overwritten.
    }
};
