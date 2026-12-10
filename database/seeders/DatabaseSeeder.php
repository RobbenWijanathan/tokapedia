<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seed only an empty shop.
        if (DB::table('accounts')->exists() || DB::table('products')->exists() || DB::table('categories')->exists() || DB::table('transactions')->exists()) {
            $this->command?->info('Existing store data detected; demo seeding was skipped.');

            return;
        }

        DB::transaction(function () {
            $this->call([
                AccountSeeder::class,
                ProductCategorySeeder::class,
                ProductSeeder::class,
                TransactionSeeder::class,
            ]);
        });
    }
}
