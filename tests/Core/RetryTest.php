<?php

namespace Tests\Core;

use ContextDev\Client;
use ContextDev\Core\Exceptions\RateLimitException;
use ContextDev\RequestOptions;
use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use Http\Mock\Client as MockClient;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
#[CoversNothing]
final class RetryTest extends TestCase
{
    public function testExplicitStopPreservesTheFirstResponse(): void
    {
        $mock = new MockClient;
        $daily = new Response(429, ['X-Should-Retry' => 'false', 'Retry-After' => '1'], '{"error_code":"KEYLESS_LIMIT_REACHED"}');
        $mock->addResponse($daily);
        $mock->addResponse(new Response(200));
        $client = new Client(apiKey: '', baseUrl: 'http://localhost', requestOptions: ['transporter' => $mock]);

        try {
            $client->request('GET', '/');
            self::fail('Expected the first rate limit to reach the caller');
        } catch (RateLimitException $e) {
            self::assertSame($daily, $e->response);
        }
        self::assertCount(1, $mock->getRequests());
    }

    #[TestWith([false])]
    #[TestWith([true])]
    public function testGuzzleReturnsTheLimitForBothTransports(bool $streaming): void
    {
        $mock = new MockHandler([
            new Response(429, ['x-should-retry' => 'false'], '{}'),
            new Response(200),
        ]);
        $guzzle = new GuzzleClient(['handler' => HandlerStack::create($mock)]);
        $client = new Client(apiKey: '', baseUrl: 'http://localhost', requestOptions: ['transporter' => $guzzle]);

        $this->expectException(RateLimitException::class);
        $client->request('GET', '/', headers: $streaming ? ['Accept' => 'text/event-stream'] : []);
    }

    public function testTemporaryRetryDelayUsesSecondsOrAnHttpDate(): void
    {
        $client = new class(apiKey: '', baseUrl: 'http://localhost') extends Client {
            public function delay(string $header): float
            {
                return $this->retryDelay(new RequestOptions, 1, new Response(429, ['Retry-After' => $header]));
            }
        };

        self::assertSame(0.0, $client->delay('0'));
        self::assertSame(1.5, $client->delay('1.5'));
        $httpDate = 'D, d M Y H:i:s \G\M\T';
        self::assertSame(0.0, $client->delay(gmdate($httpDate, time() - 60)));
        self::assertEqualsWithDelta(60.0, $client->delay(gmdate($httpDate, time() + 60)), 1.0);
    }

    #[TestWith([''])]
    #[TestWith(['<html>Rate limited</html>'])]
    public function testGatewayLimitKeepsItsStatusAndHeaders(string $body): void
    {
        $mock = new MockHandler([new Response(429, ['X-Should-Retry' => 'false', 'Retry-After' => '500'], $body)]);
        $guzzle = new GuzzleClient(['handler' => HandlerStack::create($mock)]);
        $client = new Client(apiKey: '', baseUrl: 'http://localhost', requestOptions: ['transporter' => $guzzle]);

        try {
            $client->request('GET', '/');
            self::fail('Expected a rate limit even without a JSON body');
        } catch (RateLimitException $e) {
            self::assertSame(429, $e->status);
            self::assertSame('500', $e->response?->getHeaderLine('Retry-After'));
        }
    }

    public function testDelayAboveTheBudgetReturnsTheOriginalLimit(): void
    {
        $mock = new MockClient;
        $mock->addResponse(new Response(429, ['Retry-After' => '1'], '{}'));
        $mock->addResponse(new Response(200));
        $client = new Client(apiKey: '', baseUrl: 'http://localhost', requestOptions: ['transporter' => $mock, 'maxRetryDelay' => 0.5]);

        $this->expectException(RateLimitException::class);
        $client->request('GET', '/');
    }

    public function testDisabledRetriesStillTakePrecedence(): void
    {
        $mock = new MockClient;
        $mock->addResponse(new Response(429, ['X-Should-Retry' => 'true'], '{}'));
        $mock->addResponse(new Response(200));
        $client = new Client(apiKey: '', baseUrl: 'http://localhost', requestOptions: ['transporter' => $mock, 'maxRetries' => 0]);

        $this->expectException(RateLimitException::class);
        $client->request('GET', '/');
    }

    /**
     * @param array{maxRetries?:int,timeout?:float}|null $overrides
     */
    #[TestWith([1, null, 2])]
    #[TestWith([0, ['timeout' => 1.0], 1])]
    #[TestWith([0, ['maxRetries' => 1], 2])]
    public function testScrapeHonorsTheClientRetryBudgetUnlessOverridden(int $retries, ?array $overrides, int $requests): void
    {
        $mock = new MockClient;
        $mock->setDefaultResponse(new Response(429, ['Retry-After' => '0'], '{}'));
        $client = new Client(apiKey: '', baseUrl: 'http://localhost', requestOptions: ['transporter' => $mock, 'maxRetries' => $retries]);

        try {
            $client->web->scrape(url: 'https://example.com', requestOptions: $overrides);
            self::fail('Expected a rate limit after the allowed retries');
        } catch (RateLimitException $e) {
            self::assertCount($requests, $mock->getRequests());
        }
    }

    public function testTemporaryLimitStillRetries(): void
    {
        $mock = new MockClient;
        $mock->addResponse(new Response(429, ['Retry-After' => '0'], '{}'));
        $mock->addResponse(new Response(200));
        $client = new Client(apiKey: '', baseUrl: 'http://localhost', requestOptions: ['transporter' => $mock]);

        $client->request('GET', '/');

        self::assertCount(2, $mock->getRequests());
    }
}
