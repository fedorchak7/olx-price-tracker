<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Enums\ListingStatus;
use App\Models\Listing;
use App\Services\ListingChecker;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class CheckListingPriceJob implements ShouldBeUnique, ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $backoff = 60;

    public int $timeout = 30;

    public function __construct(
        private readonly int $listingId,
    ) {}

    public function uniqueId(): string
    {
        return (string) $this->listingId;
    }

    public function handle(ListingChecker $checker): void
    {
        $listing = Listing::find($this->listingId);

        if ($listing === null || $listing->status === ListingStatus::Removed) {
            return;
        }

        $checker->check($listing);
    }
}
