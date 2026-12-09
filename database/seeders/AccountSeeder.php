<?php

namespace Database\Seeders;

use App\Models\Account;
use Illuminate\Database\Seeder;

class AccountSeeder extends Seeder
{
    public function run(): void
    {
        Account::firstOrCreate(['email' => 'admin@tokapedia.test'], [
            'id' => 'AC001',
            'username' => 'admin.tokapedia',
            'full_name' => 'Nadia Prameswari',
            'password' => 'AdminPass123!',
            'address' => 'Jl. Kemang Raya 33, Jakarta Selatan',
            'role' => 'Admin',
        ]);
        Account::firstOrCreate(['email' => 'member@tokapedia.test'], [
            'id' => 'AC002',
            'username' => 'raka.member',
            'full_name' => 'Raka Mahendra',
            'password' => 'MemberPass123!',
            'address' => 'Jl. Cempaka Putih 18, Jakarta Pusat',
            'role' => 'Member',
        ]);
    }
}
