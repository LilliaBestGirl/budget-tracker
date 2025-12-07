<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = ['Bills', 'Groceries', 'Leisure', 'Furniture', 'Transportation'];
        $date = fake()->dateTimeBetween('2025-12-01', '2025-12-30');

        return [
            'name' => fake()->word(),
            'amount' => fake()->randomFloat(2, 10, 1000),
            'category' => fake()->randomElement($categories),
            'transaction_type' => fake()->randomElement(['Income', 'Expense']),
            'note' => fake()->sentence(),
            'created_at' => $date,
            'updated_at' => $date
        ];
    }
}
