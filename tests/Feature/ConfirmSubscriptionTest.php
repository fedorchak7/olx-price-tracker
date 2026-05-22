<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Subscription;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ConfirmSubscriptionTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_token_confirms_subscription(): void
    {
        $subscription = Subscription::factory()->create(['verification_token' => 'valid-token']);

        $this->get('/subscriptions/confirm/valid-token')->assertStatus(200);

        $subscription->refresh();
        $this->assertNotNull($subscription->email_verified_at);
        $this->assertNull($subscription->verification_token);
        $this->assertTrue($subscription->is_active);
    }

    public function test_invalid_token_shows_error_page(): void
    {
        $this->get('/subscriptions/confirm/unknown-token')
            ->assertStatus(200)
            ->assertSee('Invalid');
    }

    public function test_token_can_only_be_used_once(): void
    {
        Subscription::factory()->create(['verification_token' => 'one-time-token']);

        $this->get('/subscriptions/confirm/one-time-token')->assertSee('confirmed');
        $this->get('/subscriptions/confirm/one-time-token')->assertSee('Invalid');
    }
}
