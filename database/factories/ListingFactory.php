<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\ListingStatus;
use App\Models\Listing;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Listing>
 */
class ListingFactory extends Factory
{
    protected $model = Listing::class;

    public function definition(): array
    {
        $url = 'https://www.olx.ua/d/uk/obyavlenie/'.$this->faker->slug().'-ID'.Str::random(7).'.html';

        return [
            'url' => $url,
            'url_hash' => Listing::hashUrl($url),
            'title' => $this->faker->sentence(3),
            'current_price' => $this->faker->numberBetween(100, 50000),
            'previous_price' => null,
            'currency' => 'UAH',
            'status' => ListingStatus::Active,
            'last_checked_at' => now(),
        ];
    }

    public function removed(): self
    {
        return $this->state(fn () => ['status' => ListingStatus::Removed]);
    }

    public function withoutPrice(): self
    {
        return $this->state(fn () => [
            'current_price' => null,
            'previous_price' => null,
            'last_checked_at' => null,
        ]);
    }
}
