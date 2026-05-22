<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\ListingStatus;
use App\Models\Listing;
use App\Models\Subscription;
use App\Notifications\PriceChangedNotification;
use App\Services\Olx\Exceptions\ListingRemovedException;
use App\Services\Olx\Exceptions\PriceParseException;
use App\Services\Olx\OlxClient;
use App\Services\Olx\OlxPriceParser;
use Illuminate\Support\Facades\DB;

class ListingChecker
{
    public function __construct(
        private readonly OlxClient $client,
        private readonly OlxPriceParser $parser,
    ) {}

    public function check(Listing $listing): void
    {
        try {
            $result = $this->parser->parse($this->client->fetch($listing->url));
        } catch (ListingRemovedException) {
            $listing->update(['status' => ListingStatus::Removed, 'last_checked_at' => now()]);

            return;
        } catch (PriceParseException) {
            $listing->update(['status' => ListingStatus::Error, 'last_checked_at' => now()]);

            return;
        }

        $oldPrice = $listing->current_price;
        $newPrice = $result->price;

        if ($oldPrice === null) {
            $listing->update([
                'title' => $result->title ?? $listing->title,
                'current_price' => $newPrice,
                'currency' => $result->currency,
                'status' => ListingStatus::Active,
                'last_checked_at' => now(),
            ]);

            return;
        }

        if ((int) round($newPrice * 100) === (int) round((float) $oldPrice * 100)) {
            $listing->update(['status' => ListingStatus::Active, 'last_checked_at' => now()]);

            return;
        }

        DB::transaction(function () use ($listing, $oldPrice, $newPrice, $result): void {
            $listing->priceChanges()->create([
                'old_price' => $oldPrice,
                'new_price' => $newPrice,
                'currency' => $result->currency,
                'detected_at' => now(),
            ]);

            $listing->update([
                'previous_price' => $oldPrice,
                'current_price' => $newPrice,
                'currency' => $result->currency,
                'status' => ListingStatus::Active,
                'last_checked_at' => now(),
            ]);
        });

        $listing->subscriptions()->notifiable()->get()->each(
            fn (Subscription $subscription) => $subscription->notify(
                new PriceChangedNotification($listing, (float) $oldPrice, $newPrice)
            )
        );
    }
}
