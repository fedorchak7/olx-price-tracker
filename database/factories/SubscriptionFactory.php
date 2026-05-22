<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Listing;
use App\Models\Subscription;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Subscription>
 */
class SubscriptionFactory extends Factory
{
    protected $model = Subscription::class;

    public function definition(): array
    {
        return [
            'listing_id' => Listing::factory(),
            'email' => $this->faker->unique()->safeEmail(),
            'verification_token' => Str::random(64),
            'email_verified_at' => null,
            'is_active' => true,
        ];
    }

    public function confirmed(): self
    {
        return $this->state(fn () => [
            'verification_token' => null,
            'email_verified_at' => now(),
        ]);
    }

    public function inactive(): self
    {
        return $this->state(fn () => ['is_active' => false]);
    }
}
