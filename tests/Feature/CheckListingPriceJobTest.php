<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\ListingStatus;
use App\Jobs\CheckListingPriceJob;
use App\Models\Listing;
use App\Models\Subscription;
use App\Notifications\PriceChangedNotification;
use App\Services\ListingChecker;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class CheckListingPriceJobTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'olx.request.retries' => 1,
            'olx.request.retry_delay_ms' => 0,
            'olx.request.min_body_bytes' => 0,
        ]);
    }

    private function runJob(Listing $listing): void
    {
        (new CheckListingPriceJob($listing->id))->handle(app(ListingChecker::class));
    }

    private function priceHtml(int $price): string
    {
        return '<html><head><meta property="og:title" content="Item: '.$price.' грн. - на Olx" /></head><body></body></html>';
    }

    public function test_first_check_sets_baseline_price_without_notifying(): void
    {
        Notification::fake();
        Http::fake(['*' => Http::response($this->priceHtml(5000))]);

        $listing = Listing::factory()->withoutPrice()->create();
        Subscription::factory()->confirmed()->for($listing)->create();

        $this->runJob($listing);

        $this->assertSame(5000.0, (float) $listing->fresh()->current_price);
        $this->assertSame(0, $listing->priceChanges()->count());
        Notification::assertNothingSent();
    }

    public function test_price_change_is_recorded_and_notified(): void
    {
        Notification::fake();
        Http::fake(['*' => Http::response($this->priceHtml(4000))]);

        $listing = Listing::factory()->create(['current_price' => 5000]);
        Subscription::factory()->confirmed()->for($listing)->create();

        $this->runJob($listing);

        $listing->refresh();
        $this->assertSame(4000.0, (float) $listing->current_price);
        $this->assertSame(5000.0, (float) $listing->previous_price);
        $this->assertDatabaseHas('price_changes', [
            'listing_id' => $listing->id,
            'old_price' => 5000,
            'new_price' => 4000,
        ]);
        Notification::assertSentTimes(PriceChangedNotification::class, 1);
    }

    public function test_unconfirmed_subscriber_is_not_notified(): void
    {
        Notification::fake();
        Http::fake(['*' => Http::response($this->priceHtml(4000))]);

        $listing = Listing::factory()->create(['current_price' => 5000]);
        Subscription::factory()->for($listing)->create();

        $this->runJob($listing);

        $this->assertSame(1, $listing->priceChanges()->count());
        Notification::assertNothingSent();
    }

    public function test_removed_listing_is_marked_removed(): void
    {
        Http::fake(['*' => Http::response('', 410)]);

        $listing = Listing::factory()->create();

        $this->runJob($listing);

        $this->assertSame(ListingStatus::Removed, $listing->fresh()->status);
    }

    public function test_unparseable_page_marks_listing_as_error(): void
    {
        Http::fake(['*' => Http::response('<html><head><title>No price</title></head><body>text</body></html>')]);

        $listing = Listing::factory()->create();

        $this->runJob($listing);

        $this->assertSame(ListingStatus::Error, $listing->fresh()->status);
    }
}
