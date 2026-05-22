<?php

declare(strict_types=1);

namespace App\Services\Olx;

use App\Services\Olx\Exceptions\ListingRemovedException;
use App\Services\Olx\Exceptions\OlxException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use Throwable;

class OlxClient
{
    public function fetch(string $url): string
    {
        $config = config('olx.request');

        try {
            $response = Http::withHeaders([
                'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                'Accept-Language' => 'uk-UA,uk;q=0.9,en;q=0.8',
            ])
                ->withUserAgent(Arr::random(config('olx.user_agents')))
                ->timeout($config['timeout'])
                ->connectTimeout($config['connect_timeout'])
                ->retry($config['retries'], $config['retry_delay_ms'], throw: false)
                ->get($url);
        } catch (Throwable $e) {
            throw new OlxException('Failed to reach OLX: '.$e->getMessage(), previous: $e);
        }

        if (in_array($response->status(), [404, 410], true)) {
            throw new ListingRemovedException("Listing is no longer available (HTTP {$response->status()}).");
        }

        if (! $response->successful()) {
            throw new OlxException("OLX returned HTTP {$response->status()}.");
        }

        $body = $response->body();

        if (strlen($body) < $config['min_body_bytes']) {
            throw new OlxException('OLX response is suspiciously short, possibly blocked.');
        }

        return $body;
    }
}
