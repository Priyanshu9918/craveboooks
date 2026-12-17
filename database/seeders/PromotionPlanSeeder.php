<?php

namespace Database\Seeders;

use App\Models\PromotionPlan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PromotionPlanSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $plans = [
            [
                'name' => 'Starter Shelf',
                'slug' => 'starter-shelf',
                'description' => 'A considered introduction for a new release.',
                'price' => 8.99,
                'features' => ['Homepage discovery for 3 days', 'Newsletter mention', 'Basic campaign report'],
                'is_featured' => false,
                'sort_order' => 1,
            ],
            [
                'name' => 'Spotlight Feature',
                'slug' => 'spotlight-feature',
                'description' => 'A brighter placement for readers looking for their next book.',
                'price' => 17.99,
                'features' => ['Homepage feature for 7 days', 'Newsletter mention', 'Social media feature'],
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Bestseller Boost',
                'slug' => 'bestseller-boost',
                'description' => 'A week-long campaign across our reader channels.',
                'price' => 34.99,
                'features' => ['Homepage feature for 14 days', 'Two newsletter mentions', 'Social media feature', 'Campaign report'],
                'is_featured' => false,
                'sort_order' => 3,
            ],
            [
                'name' => 'Author’s Choice',
                'slug' => 'authors-choice',
                'description' => 'Our most complete package for a standout launch.',
                'price' => 59.99,
                'features' => ['Homepage feature for 30 days', 'Three newsletter mentions', 'Two social features', 'Editorial spotlight', 'Campaign report'],
                'is_featured' => false,
                'sort_order' => 4,
            ],
        ];

        foreach ($plans as $plan) {
            PromotionPlan::updateOrCreate(
                ['slug' => $plan['slug']],
                [...$plan, 'currency' => 'USD'],
            );
        }
    }
}
