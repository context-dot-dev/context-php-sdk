<?php

declare(strict_types=1);

namespace ContextDev\Services;

use ContextDev\Client;
use ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse;
use ContextDev\ContextDevSearchParams;
use ContextDev\ContextDevSearchParams\Swarm;
use ContextDev\ContextDevSearchParams\TimeoutOpts;
use ContextDev\ContextDevSearchParams\Zdr;
use ContextDev\Core\Contracts\BaseResponse;
use ContextDev\Core\Exceptions\APIException;
use ContextDev\RequestOptions;
use ContextDev\ServiceContracts\ContextDevClientRawContract;

/**
 * @phpstan-import-type IndexShape from \ContextDev\ContextDevSearchParams\Index
 * @phpstan-import-type SwarmShape from \ContextDev\ContextDevSearchParams\Swarm
 * @phpstan-import-type TimeoutOptsShape from \ContextDev\ContextDevSearchParams\TimeoutOpts
 * @phpstan-import-type RequestOpts from \ContextDev\RequestOptions
 */
final class ContextDevClientRawService implements ContextDevClientRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Search the entire internet for web pages, news articles, research papers, 1 billion people, and 100 million companies.
     *
     * Basic web searches, up to 10 results without highlights, work without an API key, with rate limits.
     *
     * @param array{
     *   query: string,
     *   cursor?: string,
     *   index?: IndexShape,
     *   limit?: int,
     *   policies?: list<string>,
     *   swarm?: Swarm|SwarmShape,
     *   tags?: list<string>,
     *   timeoutOpts?: TimeoutOpts|TimeoutOptsShape,
     *   zdr?: Zdr|value-of<Zdr>,
     * }|ContextDevSearchParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ContextDevClientServiceSearchResponse>
     *
     * @throws APIException
     */
    public function search(
        array|ContextDevSearchParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ContextDevSearchParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'search',
            body: (object) $parsed,
            options: $options,
            convert: ContextDevClientServiceSearchResponse::class,
        );
    }
}
