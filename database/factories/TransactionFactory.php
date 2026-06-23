<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TransactionFactory extends Factory
{
    public function definition(): array
    {
        $total = fake()->numberBetween(25000, 500000);

        return [
            'invoice_number' => 'INV-'.now()->format('Ymd').'-'.fake()->unique()->numerify('#####'),
            'user_id' => User::factory()->state(['role' => 'kasir']),
            'subtotal' => $total,
            'total' => $total,
            'paid_amount' => $total + fake()->numberBetween(0, 50000),
            'change_amount' => fake()->numberBetween(0, 50000),
            'transaction_date' => fake()->dateTimeBetween('-30 days'),
        ];
    }
}
