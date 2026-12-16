<?php

namespace Tests\Services;

use ContextDev\Brand\BrandGetResponse;
use ContextDev\Brand\BrandLookupResponse;
use ContextDev\Brand\BrandSearchResponse;
use ContextDev\Client;
use ContextDev\Core\Util;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Tests\UnsupportedMockTests;

/**
 * @internal
 */
#[CoversNothing]
final class BrandTest extends TestCase
{
    protected Client $client;

    protected function setUp(): void
    {
        parent::setUp();

        $testUrl = Util::getenv('TEST_API_BASE_URL') ?: 'http://127.0.0.1:4010';
        $client = new Client(apiKey: 'My API Key', baseUrl: $testUrl);

        $this->client = $client;
    }

    #[Test]
    public function testRetrieve(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->brand->retrieve(
            domain: 'xxx',
            type: 'by_transaction',
            name: 'xxx',
            email: 'dev@stainless.com',
            ticker: 'ticker',
            directURL: 'https://example.com',
            transactionInfo: 'xxx',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(BrandGetResponse::class, $result);
    }

    #[Test]
    public function testRetrieveWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->brand->retrieve(
            domain: 'xxx',
            type: 'by_transaction',
            forceLanguage: 'afrikaans',
            maxAgeMs: 0,
            maxSpeed: true,
            policies: ['pol_3f9c2a7e5b8d4c1f9a6e0b2d7c4f8a1e'],
            tags: ['production', 'team-alpha'],
            timeoutOpts: ['milliseconds' => 1000, 'behavior' => 'fail'],
            zdr: 'enabled',
            name: 'xxx',
            country: 'af',
            email: 'dev@stainless.com',
            ticker: 'ticker',
            tickerExchange: 'AMEX',
            directURL: 'https://example.com',
            transactionInfo: 'xxx',
            city: 'city',
            highConfidenceOnly: true,
            mcc: 'string',
            phone: 'string',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(BrandGetResponse::class, $result);
    }

    #[Test]
    public function testLookup(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->brand->lookup(
            domain: 'xxx',
            type: 'by_transaction',
            name: 'xxx',
            email: 'dev@stainless.com',
            ticker: 'ticker',
            directURL: 'https://example.com',
            transactionInfo: 'xxx',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(BrandLookupResponse::class, $result);
    }

    #[Test]
    public function testLookupWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->brand->lookup(
            domain: 'xxx',
            type: 'by_transaction',
            forceLanguage: 'afrikaans',
            maxAgeMs: 0,
            maxSpeed: true,
            policies: ['pol_3f9c2a7e5b8d4c1f9a6e0b2d7c4f8a1e'],
            tags: ['production', 'team-alpha'],
            timeoutOpts: ['milliseconds' => 1000, 'behavior' => 'fail'],
            zdr: 'enabled',
            name: 'xxx',
            country: 'af',
            email: 'dev@stainless.com',
            ticker: 'ticker',
            tickerExchange: 'AMEX',
            directURL: 'https://example.com',
            transactionInfo: 'xxx',
            city: 'city',
            highConfidenceOnly: true,
            mcc: 'string',
            phone: 'string',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(BrandLookupResponse::class, $result);
    }

    #[Test]
    public function testSearch(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->brand->search(query: 'x');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(BrandSearchResponse::class, $result);
    }

    #[Test]
    public function testSearchWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->brand->search(
            query: 'x',
            autocomplete: true,
            country: 'US',
            language: 'afrikaans',
            queryBy: ['name'],
            tags: ['production', 'team-alpha'],
            typoTolerance: 0,
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(BrandSearchResponse::class, $result);
    }
}
