<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\PlannedPurchase;
use App\Models\User;
use App\Support\AppDay;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PlannedPurchase>
 */
class PlannedPurchaseFactory extends Factory
{
    /**
     * An unbought, exact purchase of the App Day month on a Running expense
     * Category of the same User.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $today = AppDay::today();

        return [
            'user_id' => User::factory(),
            'category_id' => fn (array $attributes): int => Category::factory()->expense()->create(['user_id' => $attributes['user_id']])->id,
            'year' => $today->year,
            'month' => $today->month,
            'description' => fake()->words(2, true),
            'amount_minor_units' => fake()->numberBetween(100, 500000),
            'is_approximate' => false,
        ];
    }

    public function approximate(): static
    {
        return $this->state(fn (): array => [
            'is_approximate' => true,
        ]);
    }

    public function inMonth(int $year, int $month): static
    {
        return $this->state(fn (): array => [
            'year' => $year,
            'month' => $month,
        ]);
    }
}
