<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Rules\ValidOlxAdUrl;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ValidOlxAdUrlTest extends TestCase
{
    #[DataProvider('urlProvider')]
    public function test_validates_olx_ad_urls(string $url, bool $shouldPass): void
    {
        $failed = false;
        (new ValidOlxAdUrl)->validate('url', $url, function () use (&$failed): void {
            $failed = true;
        });

        $this->assertSame($shouldPass, ! $failed);
    }

    public static function urlProvider(): array
    {
        return [
            'valid uk ad' => ['https://www.olx.ua/d/uk/obyavlenie/macbook-pro-ID10hoyE.html', true],
            'valid short ad' => ['https://olx.ua/d/obyavlenie/test-IDabc123.html', true],
            'search page' => ['https://www.olx.ua/uk/list/q-iphone/', false],
            'other site' => ['https://google.com', false],
            'not a url' => ['not-a-url', false],
        ];
    }
}
