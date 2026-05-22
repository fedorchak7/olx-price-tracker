<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Jobs\CheckListingPriceJob;
use App\Models\Listing;
use App\Models\Subscription;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class CheckListingPricesCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_dispatches_one_job_per_trackable_listing(): void
    {
        Queue::fake();

        $tracked = Listing::factory()->count(2)->create();
        $tracked->each(fn (Listing $listing) => Subscription::factory()->confirmed()->for($listing)->create());

        $unconfirmed = Listing::factory()->create();
        Subscription::factory()->for($unconfirmed)->create();

        $removed = Listing::factory()->removed()->create();
        Subscription::factory()->confirmed()->for($removed)->create();

        $this->artisan('olx:check-prices')->assertSuccessful();

        Queue::assertPushed(CheckListingPriceJob::class, 2);
    }

    public function test_listing_with_many_subscribers_is_checked_once(): void
    {
        Queue::fake();

        $listing = Listing::factory()->create();
        Subscription::factory()->confirmed()->count(3)->for($listing)->create();

        $this->artisan('olx:check-prices')->assertSuccessful();

        Queue::assertPushed(CheckListingPriceJob::class, 1);
    }
}
