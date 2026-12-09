<?php

namespace Database\Seeders;

use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            ['TR001', 'TD001', '2026-12-01', 'PR002', 'Everyday Cotton Hoodie', 225000, 1],
            ['TR002', 'TD002', '2026-12-05', 'PR003', 'Compact Wireless Keyboard', 165000, 2],
        ];

        foreach ($samples as [$id, $detailId, $date, $productId, $name, $price, $quantity]) {
            Transaction::firstOrCreate(['id' => $id], [
                'account_id' => 'AC002',
                'transaction_date' => $date,
                'shipping_address' => 'Jl. Cempaka Putih 18, Jakarta Pusat',
            ]);
            TransactionDetail::firstOrCreate(['id' => $detailId], [
                'transaction_id' => $id,
                'product_id' => $productId,
                'product_name' => $name,
                'price' => $price,
                'quantity' => $quantity,
            ]);
        }
    }
}
