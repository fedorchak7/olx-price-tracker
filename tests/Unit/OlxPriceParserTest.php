<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Services\Olx\Exceptions\PriceParseException;
use App\Services\Olx\OlxPriceParser;
use PHPUnit\Framework\TestCase;

class OlxPriceParserTest extends TestCase
{
    private OlxPriceParser $parser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->parser = new OlxPriceParser;
    }

    public function test_parses_price_from_og_title(): void
    {
        $html = '<html><head><meta property="og:title" content="MacBook Pro: 38 900 грн. - Ноутбуки Київ на Olx" /></head><body></body></html>';

        $result = $this->parser->parse($html);

        $this->assertSame(38900.0, $result->price);
        $this->assertSame('UAH', $result->currency);
        $this->assertSame('MacBook Pro', $result->title);
    }

    public function test_parses_usd_price_from_title_tag(): void
    {
        $html = '<html><head><title>Квартира: 250$ - Нерухомість Київ на Olx</title></head><body></body></html>';

        $result = $this->parser->parse($html);

        $this->assertSame(250.0, $result->price);
        $this->assertSame('USD', $result->currency);
    }

    public function test_parses_decimal_price(): void
    {
        $html = '<html><head><title>Кабель USB: 99.50 грн. - Аксесуари на Olx</title></head><body></body></html>';

        $result = $this->parser->parse($html);

        $this->assertSame(99.5, $result->price);
    }

    public function test_og_title_is_preferred_over_title_tag(): void
    {
        $html = '<html><head>'
            .'<meta property="og:title" content="Item: 100 грн. - на Olx" />'
            .'<title>Item: 200 грн. - на Olx</title>'
            .'</head><body></body></html>';

        $result = $this->parser->parse($html);

        $this->assertSame(100.0, $result->price);
    }

    public function test_throws_when_no_price_found(): void
    {
        $this->expectException(PriceParseException::class);

        $this->parser->parse('<html><head><title>Listing without a price</title></head><body></body></html>');
    }
}
