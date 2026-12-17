<?php

namespace Database\Factories;

use App\Models\PromotionPlan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PromotionPlan>
 */
class PromotionPlanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(2, true),
            'slug' => fake()->unique()->slug(2),
            'description' => fake()->sentence(),
            'price' => fake()->randomFloat(2, 10, 60),
            'currency' => 'USD',
            'features' => [fake()->sentence(4), fake()->sentence(4)],
            'is_featured' => false,
            'sort_order' => 1,
        ];
    }
}
