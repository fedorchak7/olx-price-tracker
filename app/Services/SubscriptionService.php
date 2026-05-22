<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\ListingStatus;
use App\Enums\SubscriptionResult;
use App\Models\Listing;
use App\Models\Subscription;
use App\Notifications\ConfirmSubscriptionNotification;
use Illuminate\Support\Str;

class SubscriptionService
{
    public function subscribe(string $url, string $email): SubscriptionResult
    {
        $listing = Listing::firstOrCreate(
            ['url_hash' => Listing::hashUrl($url)],
            ['url' => $url, 'currency' => 'UAH', 'status' => ListingStatus::Active],
        );

        $subscription = $listing->subscriptions()->where('email', $email)->first();

        if ($subscription !== null && $subscription->isConfirmed()) {
            return SubscriptionResult::AlreadyConfirmed;
        }

        if ($subscription === null) {
            $subscription = $listing->subscriptions()->create([
                'email' => $email,
                'verification_token' => Str::random(64),
            ]);
            $result = SubscriptionResult::Created;
        } else {
            $subscription->update(['verification_token' => Str::random(64)]);
            $result = SubscriptionResult::ResentConfirmation;
        }

        $subscription->notify(new ConfirmSubscriptionNotification($subscription->verification_token));

        return $result;
    }

    public function confirm(string $token): ?Subscription
    {
        $subscription = Subscription::where('verification_token', $token)->first();

        if ($subscription === null) {
            return null;
        }

        $subscription->update([
            'verification_token' => null,
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        return $subscription;
    }
}
