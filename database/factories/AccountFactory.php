<?php

namespace Database\Factories;

use App\Models\Account;
use App\Support\StoreId;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Account>
 */
class AccountFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id' => StoreId::next(Account::class, 'AC'),
            'username' => fake()->unique()->userName(),
            'full_name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'password' => 'Password123!',
            'address' => fake()->address(),
            'role' => 'Member',
        ];
    }
}
