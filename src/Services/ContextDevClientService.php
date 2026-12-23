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
use ContextDev\ContextDevSearchParams\Swarm;
use ContextDev\ContextDevSearchParams\TimeoutOpts;
use ContextDev\ContextDevSearchParams\Zdr;
use ContextDev\Core\Exceptions\APIException;
use ContextDev\Core\Util;
use ContextDev\RequestOptions;
use ContextDev\ServiceContracts\ContextDevClientContract;

/**
 * @phpstan-import-type IndexShape from \ContextDev\ContextDevSearchParams\Index
 * @phpstan-import-type SwarmShape from \ContextDev\ContextDevSearchParams\Swarm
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
     * Search the entire internet for web pages, news articles, research papers, 1 billion people, and 100 million companies.
     *
     * Basic web searches, up to 10 results without highlights, work without an API key, with rate limits.
     *
     * @param string $query What to search for, in plain language. Up to 500 characters, or 5000 in `ultra` mode.
     * @param string $cursor `next_cursor` from the previous page. Keep the same `query`, `index`, and `limit`. Not available on `web`, which returns every result in one page.
     * @param IndexShape $index What to search: `web`, `news`, `scholar`, `people`, or `companies`, each with its own filters. Defaults to `web`.
     * @param int $limit results per page
     * @param list<string> $policies IDs of access policies to apply. A URL must pass all of them. Access policies must be enabled for your organization.
     * @param Swarm|SwarmShape $swarm Return only results not yet claimed by this swarm in the last 24 hours. Requires authentication and is unavailable with zero data retention.
     * @param list<string> $tags Labels for this request. Filter usage and logs by them in the dashboard or with `GET /org/logs`.
     * @param TimeoutOpts|TimeoutOptsShape $timeoutOpts Time limit for the request. It fails with 408 when time runs out.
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
        Swarm|array|null $swarm = null,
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
                'swarm' => $swarm,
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
