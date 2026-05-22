<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Listing;
use App\Models\Subscription;
use App\Notifications\ConfirmSubscriptionNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class CreateSubscriptionTest extends TestCase
{
    use RefreshDatabase;

    private const URL = 'https://www.olx.ua/d/uk/obyavlenie/macbook-pro-ID10hoyE.html';

    public function test_creates_subscription_and_sends_confirmation(): void
    {
        Notification::fake();

        $response = $this->postJson('/api/subscriptions', [
            'url' => self::URL,
            'email' => 'buyer@example.com',
        ]);

        $response->assertStatus(201)->assertJsonPath('success', true);

        $this->assertDatabaseHas('listings', ['url' => self::URL]);
        $this->assertDatabaseHas('subscriptions', ['email' => 'buyer@example.com']);
        Notification::assertSentTimes(ConfirmSubscriptionNotification::class, 1);
    }

    public function test_rejects_invalid_url(): void
    {
        $this->postJson('/api/subscriptions', [
            'url' => 'https://google.com',
            'email' => 'buyer@example.com',
        ])->assertStatus(422)->assertJsonValidationErrorFor('url');
    }

    public function test_rejects_invalid_email(): void
    {
        $this->postJson('/api/subscriptions', [
            'url' => self::URL,
            'email' => 'not-an-email',
        ])->assertStatus(422)->assertJsonValidationErrorFor('email');
    }

    public function test_same_listing_is_not_duplicated(): void
    {
        Notification::fake();

        $this->postJson('/api/subscriptions', ['url' => self::URL, 'email' => 'first@example.com'])->assertStatus(201);
        $this->postJson('/api/subscriptions', ['url' => self::URL, 'email' => 'second@example.com'])->assertStatus(201);

        $this->assertSame(1, Listing::count());
        $this->assertSame(2, Subscription::count());
    }

    public function test_url_variants_of_the_same_ad_resolve_to_one_listing(): void
    {
        Notification::fake();

        $base = 'https://www.olx.ua/d/uk/obyavlenie/horosh-diski-ID10uJQx.html';

        $this->postJson('/api/subscriptions', ['url' => $base, 'email' => 'first@example.com'])->assertStatus(201);
        $this->postJson('/api/subscriptions', ['url' => $base.'?search_reason=search', 'email' => 'second@example.com'])->assertStatus(201);

        $this->assertSame(1, Listing::count());
        $this->assertSame(2, Subscription::count());
    }

    public function test_resends_confirmation_for_unconfirmed_subscriber(): void
    {
        Notification::fake();

        $this->postJson('/api/subscriptions', ['url' => self::URL, 'email' => 'buyer@example.com'])->assertStatus(201);

        $this->postJson('/api/subscriptions', ['url' => self::URL, 'email' => 'buyer@example.com'])
            ->assertStatus(200)
            ->assertJsonPath('data.status', 'ResentConfirmation');

        $this->assertSame(1, Subscription::count());
        Notification::assertSentTimes(ConfirmSubscriptionNotification::class, 2);
    }

    public function test_already_confirmed_subscriber_is_not_resent(): void
    {
        Notification::fake();

        $listing = Listing::factory()->create(['url' => self::URL, 'url_hash' => Listing::hashUrl(self::URL)]);
        Subscription::factory()->confirmed()->for($listing)->create(['email' => 'buyer@example.com']);

        $this->postJson('/api/subscriptions', ['url' => self::URL, 'email' => 'buyer@example.com'])
            ->assertStatus(200)
            ->assertJsonPath('data.status', 'AlreadyConfirmed');

        Notification::assertNothingSent();
    }
}
