<?php

namespace Database\Factories;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Transaction::class;

    public function definition(): array
    {
        $user = User::inRandomOrder()->first();
        $total = fake()->numberBetween(10000, 200000);

        return [
            'user_id' => User::inRandomOrder()->first()->id,
            'date' => fake()->dateTime(),
            'total' => $total,
            'pay_total' => $total + fake()->numberBetween(0, 50000),
        ];
    }
}
