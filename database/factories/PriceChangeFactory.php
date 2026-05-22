<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Listing;
use App\Models\PriceChange;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PriceChange>
 */
class PriceChangeFactory extends Factory
{
    protected $model = PriceChange::class;

    public function definition(): array
    {
        return [
            'listing_id' => Listing::factory(),
            'old_price' => $this->faker->numberBetween(100, 50000),
            'new_price' => $this->faker->numberBetween(100, 50000),
            'currency' => 'UAH',
            'detected_at' => now(),
        ];
    }
}
