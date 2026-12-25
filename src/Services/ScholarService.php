<?php

declare(strict_types=1);

namespace ContextDev\Services;

use ContextDev\Client;
use ContextDev\Core\Exceptions\APIException;
use ContextDev\Core\Util;
use ContextDev\RequestOptions;
use ContextDev\Scholar\ScholarSearchParams\FilterBy;
use ContextDev\Scholar\ScholarSearchParams\Sort;
use ContextDev\Scholar\ScholarSearchResponse;
use ContextDev\ServiceContracts\ScholarContract;

/**
 * Search research papers from arXiv, Europe PMC, bioRxiv, medRxiv, ChemRxiv and PubMed.
 *
 * @phpstan-import-type FilterByShape from \ContextDev\Scholar\ScholarSearchParams\FilterBy
 * @phpstan-import-type RequestOpts from \ContextDev\RequestOptions
 */
final class ScholarService implements ScholarContract
{
    /**
     * @api
     */
    public ScholarRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new ScholarRawService($client);
    }

    /**
     * @api
     *
     * Search research papers from arXiv, Europe PMC, bioRxiv, medRxiv, ChemRxiv and PubMed. Search covers the full text when available and the abstract otherwise. Each result includes a matching passage and a link to the paper.
     *
     * @param string $query Topic or question to search for. Add an `arxiv:`, `pmcid:`, `pmid:`, or `doi:` ID to search inside one paper, such as `protein folding pmid:34265844`, or send just the ID.
     * @param string|null $cursor Cursor from the previous page's `next_cursor`. Omit for the first page.
     * @param FilterBy|FilterByShape $filterBy filter by publication date
     * @param int $limit maximum number of papers to return per page
     * @param Sort|value-of<Sort> $sort `relevance` puts the closest matches first. `date_desc` puts the newest first and undated papers last. Both cover the top 250 matches.
     * @param list<string> $tags Labels for this request. Filter usage and logs by them in the dashboard or with `GET /org/logs`.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function search(
        string $query,
        ?string $cursor = null,
        FilterBy|array|null $filterBy = null,
        int $limit = 10,
        Sort|string $sort = 'relevance',
        ?array $tags = null,
        RequestOptions|array|null $requestOptions = null,
    ): ScholarSearchResponse {
        $params = Util::removeNulls(
            [
                'query' => $query,
                'cursor' => $cursor,
                'filterBy' => $filterBy,
                'limit' => $limit,
                'sort' => $sort,
                'tags' => $tags,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->search(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
