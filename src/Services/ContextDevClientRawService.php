<?php

declare(strict_types=1);

namespace ContextDev\Services;

use ContextDev\Client;
use ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse;
use ContextDev\ContextDevSearchParams;
use ContextDev\ContextDevSearchParams\TimeoutOpts;
use ContextDev\ContextDevSearchParams\Zdr;
use ContextDev\Core\Contracts\BaseResponse;
use ContextDev\Core\Exceptions\APIException;
use ContextDev\RequestOptions;
use ContextDev\ServiceContracts\ContextDevClientRawContract;

/**
 * @phpstan-import-type IndexShape from \ContextDev\ContextDevSearchParams\Index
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
     * One endpoint for the web, news, research papers, people, and companies. Pick where to search with `index.id`, add that index's filters, and get ranked links back. Each result can include company, person, and paper records. A `self` record describes the result. A `mention` describes a person, company, or paper it references.
     *
     * Each 10 results cost 1 credit on `web`, `news`, and `scholar`, 10 on `people` (50 in `ultra` mode), and 2 on `companies` (10 in `ultra` mode). Highlights add 1 credit per 10 results.
     *
     * Page with `cursor` and `next_cursor` on every index but `web`, which returns up to 100 results in one page.
     *
     * Basic `web` searches, up to 10 results without highlights, also work without an API key, with rate limits. The other indexes and highlights need an API key.
     *
     * @param array{
     *   query: string,
     *   cursor?: string,
     *   index?: IndexShape,
     *   limit?: int,
     *   policies?: list<string>,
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
