<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\PromotionOrder;
use App\Models\PromotionPlan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PromotionOrder>
 */
class PromotionOrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'author_id' => User::factory(),
            'book_id' => Book::factory(),
            'promotion_plan_id' => PromotionPlan::factory(),
            'order_number' => 'CB-'.fake()->unique()->bothify('##########'),
            'promotion_date' => fake()->dateTimeBetween('today', '+2 months')->format('Y-m-d'),
            'amount' => fake()->randomFloat(2, 10, 60),
            'currency' => 'USD',
            'status' => PromotionOrder::STATUS_CONFIRMED,
            'payment_reference' => 'DEMO-'.fake()->unique()->bothify('??????????'),
            'confirmed_at' => now(),
        ];
    }
}
