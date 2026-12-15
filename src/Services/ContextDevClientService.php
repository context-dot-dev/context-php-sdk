<?php

declare(strict_types=1);

namespace ContextDev\Services;

use ContextDev\Client;
use ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse;
use ContextDev\ContextDevSearchParams\Index\SearchCompaniesIndex;
use ContextDev\ContextDevSearchParams\Index\SearchNewsIndex;
use ContextDev\ContextDevSearchParams\Index\SearchPeopleIndex;
use ContextDev\ContextDevSearchParams\Index\SearchScholarIndex;
use ContextDev\ContextDevSearchParams\Index\SearchWebIndex;
use ContextDev\ContextDevSearchParams\TimeoutOpts;
use ContextDev\ContextDevSearchParams\Zdr;
use ContextDev\Core\Exceptions\APIException;
use ContextDev\Core\Util;
use ContextDev\RequestOptions;
use ContextDev\ServiceContracts\ContextDevClientContract;

/**
 * @phpstan-import-type IndexShape from \ContextDev\ContextDevSearchParams\Index
 * @phpstan-import-type TimeoutOptsShape from \ContextDev\ContextDevSearchParams\TimeoutOpts
 * @phpstan-import-type RequestOpts from \ContextDev\RequestOptions
 */
final class ContextDevClientService implements ContextDevClientContract
{
    /**
     * @api
     */
    public ContextDevClientRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new ContextDevClientRawService($client);
    }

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
     * @param string $query what to search for, in plain language
     * @param string $cursor send the previous page's `next_cursor` with the same `query`, `index`, and `limit` to fetch the next page
     * @param IndexShape $index Where to search. `id` picks the index; the other fields are that index's filters. Defaults to `{ "id": "web" }`.
     * @param int $limit results per page
     * @param list<string> $policies Access policy IDs to apply; each URL must pass all of them. Requires access policies enabled for your organization; otherwise returns `ACCESS_POLICIES_NOT_ENABLED`.
     * @param list<string> $tags Labels for this request. Filter usage and request logs by them in the dashboard or with `GET /org/logs`.
     * @param TimeoutOpts|TimeoutOptsShape $timeoutOpts Request deadline. The request fails with 408 when it passes.
     * @param Zdr|value-of<Zdr> $zdr `enabled` turns on zero data retention. Returns 403 `ZDR_NOT_ENABLED` unless your organization has ZDR.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function search(
        string $query,
        ?string $cursor = null,
        SearchWebIndex|array|SearchNewsIndex|SearchScholarIndex|SearchPeopleIndex|SearchCompaniesIndex $index = [
            'id' => 'web',
        ],
        int $limit = 10,
        ?array $policies = null,
        ?array $tags = null,
        TimeoutOpts|array|null $timeoutOpts = null,
        Zdr|string $zdr = 'disabled',
        RequestOptions|array|null $requestOptions = null,
    ): ContextDevClientServiceSearchResponse {
        $params = Util::removeNulls(
            [
                'query' => $query,
                'cursor' => $cursor,
                'index' => $index,
                'limit' => $limit,
                'policies' => $policies,
                'tags' => $tags,
                'timeoutOpts' => $timeoutOpts,
                'zdr' => $zdr,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->search(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
