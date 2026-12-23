<?php

namespace Tests\Services;

use ContextDev\Client;
use ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse;
use ContextDev\Core\Util;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Tests\UnsupportedMockTests;

/**
 * @internal
 */
#[CoversNothing]
final class ContextDevClientServiceTest extends TestCase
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
    public function testSearch(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->search(query: 'attention is all you need');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(
            ContextDevClientServiceSearchResponse::class,
            $result
        );
    }

    #[Test]
    public function testSearchWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->search(
            query: 'attention is all you need',
            cursor: 'x',
            index: [
                'id' => 'web',
                'date' => ['from' => '2019-12-27', 'to' => '2019-12-27'],
                'excludeDomains' => ['reddit.com'],
                'highlights' => ['maxCharacters' => 100],
                'includeDomains' => ['xxx'],
                'languages' => ['am'],
            ],
            limit: 1,
            policies: ['pol_3f9c2a7e5b8d4c1f9a6e0b2d7c4f8a1e'],
            swarm: ['id' => 'market-research'],
            tags: ['production', 'team-alpha'],
            timeoutOpts: ['milliseconds' => 1000, 'behavior' => 'fail'],
            zdr: 'enabled',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(
            ContextDevClientServiceSearchResponse::class,
            $result
        );
    }
}
