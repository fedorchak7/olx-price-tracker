<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Notifications\ConfirmSubscriptionNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class WebSubscriptionTest extends TestCase
{
    use RefreshDatabase;

    private const URL = 'https://www.olx.ua/d/uk/obyavlenie/macbook-pro-ID10hoyE.html';

    public function test_form_page_renders(): void
    {
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Track an OLX listing price');
    }

    public function test_web_form_creates_subscription(): void
    {
        Notification::fake();

        $this->post('/subscribe', ['url' => self::URL, 'email' => 'buyer@example.com'])
            ->assertRedirect(route('home'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('subscriptions', ['email' => 'buyer@example.com']);
        Notification::assertSentTimes(ConfirmSubscriptionNotification::class, 1);
    }

    public function test_web_form_rejects_invalid_input(): void
    {
        $this->post('/subscribe', ['url' => 'https://google.com', 'email' => 'bad'])
            ->assertSessionHasErrors(['url', 'email']);
    }
}
