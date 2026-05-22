<?php

declare(strict_types=1);

use App\Console\Commands\CheckListingPricesCommand;
use Illuminate\Support\Facades\Schedule;

Schedule::command(CheckListingPricesCommand::class)
    ->cron(config('olx.schedule_cron'))
    ->withoutOverlapping();
