<?php

declare(strict_types=1);

namespace ContextDev\ServiceContracts;

use ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse;
use ContextDev\ContextDevSearchParams\Index\SearchCompaniesIndex;
use ContextDev\ContextDevSearchParams\Index\SearchNewsIndex;
use ContextDev\ContextDevSearchParams\Index\SearchPeopleIndex;
use ContextDev\ContextDevSearchParams\Index\SearchScholarIndex;
use ContextDev\ContextDevSearchParams\Index\SearchWebIndex;
use ContextDev\ContextDevSearchParams\TimeoutOpts;
use ContextDev\ContextDevSearchParams\Zdr;
use ContextDev\Core\Exceptions\APIException;
use ContextDev\RequestOptions;

/**
 * @phpstan-import-type IndexShape from \ContextDev\ContextDevSearchParams\Index
 * @phpstan-import-type TimeoutOptsShape from \ContextDev\ContextDevSearchParams\TimeoutOpts
 * @phpstan-import-type RequestOpts from \ContextDev\RequestOptions
 */
interface ContextDevClientContract
{
    /**
     * @api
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
    ): ContextDevClientServiceSearchResponse;
}
