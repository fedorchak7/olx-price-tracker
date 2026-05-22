<?php

declare(strict_types=1);

namespace App\Services\Olx;

use App\Services\Olx\Exceptions\PriceParseException;

class OlxPriceParser
{
    private const PRICE_PATTERNS = [
        ['/([\d\s\x{00a0}]+(?:[.,]\d{1,2})?)\s*грн/u', 'UAH'],
        ['/\$\s*([\d\s\x{00a0}]+(?:[.,]\d{1,2})?)/u', 'USD'],
        ['/([\d\s\x{00a0}]+(?:[.,]\d{1,2})?)\s*\$/u', 'USD'],
        ['/€\s*([\d\s\x{00a0}]+(?:[.,]\d{1,2})?)/u', 'EUR'],
        ['/([\d\s\x{00a0}]+(?:[.,]\d{1,2})?)\s*€/u', 'EUR'],
    ];

    public function parse(string $html): PriceResult
    {
        foreach ([$this->ogTitle($html), $this->titleTag($html)] as $text) {
            $result = $this->fromText($text);

            if ($result instanceof PriceResult) {
                return $result;
            }
        }

        throw new PriceParseException('Could not extract a price from the listing page.');
    }

    private function ogTitle(string $html): ?string
    {
        $patterns = [
            '/<meta[^>]+property=["\']og:title["\'][^>]+content=["\']([^"\']*)["\']/i',
            '/<meta[^>]+content=["\']([^"\']*)["\'][^>]+property=["\']og:title["\']/i',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $html, $match)) {
                return html_entity_decode(trim($match[1]), ENT_QUOTES, 'UTF-8');
            }
        }

        return null;
    }

    private function titleTag(string $html): ?string
    {
        if (preg_match('/<title[^>]*>(.*?)<\/title>/si', $html, $match)) {
            return html_entity_decode(trim($match[1]), ENT_QUOTES, 'UTF-8');
        }

        return null;
    }

    private function fromText(?string $text): ?PriceResult
    {
        if ($text === null || $text === '') {
            return null;
        }

        foreach (self::PRICE_PATTERNS as [$pattern, $currency]) {
            if (preg_match($pattern, $text, $match)) {
                $price = $this->normalizePrice($match[1]);

                if ($price > 0) {
                    return new PriceResult($price, $currency, $this->extractTitle($text));
                }
            }
        }

        return null;
    }

    private function extractTitle(string $text): ?string
    {
        if (preg_match('/^(.+?):\s*[\d\s]/u', $text, $match)) {
            return trim($match[1]);
        }

        return null;
    }

    private function normalizePrice(string $raw): float
    {
        $clean = preg_replace('/[\s\x{00a0}]+/u', '', $raw) ?? '';

        return (float) str_replace(',', '.', $clean);
    }
}
