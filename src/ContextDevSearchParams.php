<?php

declare(strict_types=1);

namespace ContextDev;

use ContextDev\ContextDevSearchParams\Index;
use ContextDev\ContextDevSearchParams\Index\SearchCompaniesIndex;
use ContextDev\ContextDevSearchParams\Index\SearchNewsIndex;
use ContextDev\ContextDevSearchParams\Index\SearchPeopleIndex;
use ContextDev\ContextDevSearchParams\Index\SearchScholarIndex;
use ContextDev\ContextDevSearchParams\Index\SearchWebIndex;
use ContextDev\ContextDevSearchParams\TimeoutOpts;
use ContextDev\ContextDevSearchParams\Zdr;
use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Concerns\SdkParams;
use ContextDev\Core\Contracts\BaseModel;

/**
 * One endpoint for the web, news, research papers, people, and companies. Pick where to search with `index.id`, add that index's filters, and get ranked links back. Each result can include company, person, and paper records. A `self` record describes the result. A `mention` describes a person, company, or paper it references.
 *
 * Each 10 results cost 1 credit on `web`, `news`, and `scholar`, 10 on `people` (50 in `ultra` mode), and 2 on `companies` (10 in `ultra` mode). Highlights add 1 credit per 10 results.
 *
 * Page with `cursor` and `next_cursor` on every index but `web`, which returns up to 100 results in one page.
 *
 * Basic `web` searches, up to 10 results without highlights, also work without an API key, with rate limits. The other indexes and highlights need an API key.
 *
 * @see ContextDev\Services\ContextDevClientService::search()
 *
 * @phpstan-import-type IndexVariants from \ContextDev\ContextDevSearchParams\Index
 * @phpstan-import-type IndexShape from \ContextDev\ContextDevSearchParams\Index
 * @phpstan-import-type TimeoutOptsShape from \ContextDev\ContextDevSearchParams\TimeoutOpts
 *
 * @phpstan-type ContextDevSearchParamsShape = array{
 *   query: string,
 *   cursor?: string|null,
 *   index?: IndexShape|null,
 *   limit?: int|null,
 *   policies?: list<string>|null,
 *   tags?: list<string>|null,
 *   timeoutOpts?: null|TimeoutOpts|TimeoutOptsShape,
 *   zdr?: null|Zdr|value-of<Zdr>,
 * }
 */
final class ContextDevSearchParams implements BaseModel
{
    /** @use SdkModel<ContextDevSearchParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * What to search for, in plain language.
     */
    #[Required]
    public string $query;

    /**
     * Send the previous page's `next_cursor` with the same `query`, `index`, and `limit` to fetch the next page.
     */
    #[Optional]
    public ?string $cursor;

    /**
     * Where to search. `id` picks the index; the other fields are that index's filters. Defaults to `{ "id": "web" }`.
     *
     * @var IndexVariants|null $index
     */
    #[Optional(union: Index::class)]
    public SearchWebIndex|SearchNewsIndex|SearchScholarIndex|SearchPeopleIndex|SearchCompaniesIndex|null $index;

    /**
     * Results per page.
     */
    #[Optional]
    public ?int $limit;

    /**
     * Access policy IDs to apply; each URL must pass all of them. Requires access policies enabled for your organization; otherwise returns `ACCESS_POLICIES_NOT_ENABLED`.
     *
     * @var list<string>|null $policies
     */
    #[Optional(list: 'string')]
    public ?array $policies;

    /**
     * Labels for this request. Filter usage and request logs by them in the dashboard or with `GET /org/logs`.
     *
     * @var list<string>|null $tags
     */
    #[Optional(list: 'string')]
    public ?array $tags;

    /**
     * Request deadline. The request fails with 408 when it passes.
     */
    #[Optional]
    public ?TimeoutOpts $timeoutOpts;

    /**
     * `enabled` turns on zero data retention. Returns 403 `ZDR_NOT_ENABLED` unless your organization has ZDR.
     *
     * @var value-of<Zdr>|null $zdr
     */
    #[Optional(enum: Zdr::class)]
    public ?string $zdr;

    /**
     * `new ContextDevSearchParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ContextDevSearchParams::with(query: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ContextDevSearchParams)->withQuery(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param IndexShape|null $index
     * @param list<string>|null $policies
     * @param list<string>|null $tags
     * @param TimeoutOpts|TimeoutOptsShape|null $timeoutOpts
     * @param Zdr|value-of<Zdr>|null $zdr
     */
    public static function with(
        string $query,
        ?string $cursor = null,
        SearchWebIndex|array|SearchNewsIndex|SearchScholarIndex|SearchPeopleIndex|SearchCompaniesIndex|null $index = null,
        ?int $limit = null,
        ?array $policies = null,
        ?array $tags = null,
        TimeoutOpts|array|null $timeoutOpts = null,
        Zdr|string|null $zdr = null,
    ): self {
        $self = new self;

        $self['query'] = $query;

        null !== $cursor && $self['cursor'] = $cursor;
        null !== $index && $self['index'] = $index;
        null !== $limit && $self['limit'] = $limit;
        null !== $policies && $self['policies'] = $policies;
        null !== $tags && $self['tags'] = $tags;
        null !== $timeoutOpts && $self['timeoutOpts'] = $timeoutOpts;
        null !== $zdr && $self['zdr'] = $zdr;

        return $self;
    }

    /**
     * What to search for, in plain language.
     */
    public function withQuery(string $query): self
    {
        $self = clone $this;
        $self['query'] = $query;

        return $self;
    }

    /**
     * Send the previous page's `next_cursor` with the same `query`, `index`, and `limit` to fetch the next page.
     */
    public function withCursor(string $cursor): self
    {
        $self = clone $this;
        $self['cursor'] = $cursor;

        return $self;
    }

    /**
     * Where to search. `id` picks the index; the other fields are that index's filters. Defaults to `{ "id": "web" }`.
     *
     * @param IndexShape $index
     */
    public function withIndex(
        SearchWebIndex|array|SearchNewsIndex|SearchScholarIndex|SearchPeopleIndex|SearchCompaniesIndex $index,
    ): self {
        $self = clone $this;
        $self['index'] = $index;

        return $self;
    }

    /**
     * Results per page.
     */
    public function withLimit(int $limit): self
    {
        $self = clone $this;
        $self['limit'] = $limit;

        return $self;
    }

    /**
     * Access policy IDs to apply; each URL must pass all of them. Requires access policies enabled for your organization; otherwise returns `ACCESS_POLICIES_NOT_ENABLED`.
     *
     * @param list<string> $policies
     */
    public function withPolicies(array $policies): self
    {
        $self = clone $this;
        $self['policies'] = $policies;

        return $self;
    }

    /**
     * Labels for this request. Filter usage and request logs by them in the dashboard or with `GET /org/logs`.
     *
     * @param list<string> $tags
     */
    public function withTags(array $tags): self
    {
        $self = clone $this;
        $self['tags'] = $tags;

        return $self;
    }

    /**
     * Request deadline. The request fails with 408 when it passes.
     *
     * @param TimeoutOpts|TimeoutOptsShape $timeoutOpts
     */
    public function withTimeoutOpts(TimeoutOpts|array $timeoutOpts): self
    {
        $self = clone $this;
        $self['timeoutOpts'] = $timeoutOpts;

        return $self;
    }

    /**
     * `enabled` turns on zero data retention. Returns 403 `ZDR_NOT_ENABLED` unless your organization has ZDR.
     *
     * @param Zdr|value-of<Zdr> $zdr
     */
    public function withZdr(Zdr|string $zdr): self
    {
        $self = clone $this;
        $self['zdr'] = $zdr;

        return $self;
    }
}
