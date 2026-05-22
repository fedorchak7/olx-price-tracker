<?php

declare(strict_types=1);

namespace App\Services\Olx;

final readonly class PriceResult
{
    public function __construct(
        public float $price,
        public string $currency,
        public ?string $title = null,
    ) {}
}
