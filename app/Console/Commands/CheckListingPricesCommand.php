<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Jobs\CheckListingPriceJob;
use App\Models\Listing;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Collection;

class CheckListingPricesCommand extends Command
{
    protected $signature = 'olx:check-prices {--listing= : Check a single listing by id}';

    protected $description = 'Dispatch price-check jobs for tracked OLX listings';

    public function handle(): int
    {
        $listingId = $this->option('listing');

        if ($listingId !== null) {
            CheckListingPriceJob::dispatch((int) $listingId);
            $this->info("Dispatched price check for listing {$listingId}.");

            return self::SUCCESS;
        }

        $count = 0;

        Listing::trackable()->chunkById(100, function (Collection $listings) use (&$count): void {
            foreach ($listings as $listing) {
                CheckListingPriceJob::dispatch($listing->id);
                $count++;
            }
        });

        $this->info("Dispatched {$count} listing price check(s).");

        return self::SUCCESS;
    }
}
