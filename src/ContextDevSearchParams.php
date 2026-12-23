<?php

declare(strict_types=1);

namespace ContextDev;

use ContextDev\ContextDevSearchParams\Index;
use ContextDev\ContextDevSearchParams\Index\SearchCompaniesIndex;
use ContextDev\ContextDevSearchParams\Index\SearchNewsIndex;
use ContextDev\ContextDevSearchParams\Index\SearchPeopleIndex;
use ContextDev\ContextDevSearchParams\Index\SearchScholarIndex;
use ContextDev\ContextDevSearchParams\Index\SearchWebIndex;
use ContextDev\ContextDevSearchParams\Swarm;
use ContextDev\ContextDevSearchParams\TimeoutOpts;
use ContextDev\ContextDevSearchParams\Zdr;
use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Concerns\SdkParams;
use ContextDev\Core\Contracts\BaseModel;

/**
 * Search the entire internet for web pages, news articles, research papers, 1 billion people, and 100 million companies.
 *
 * Basic web searches, up to 10 results without highlights, work without an API key, with rate limits.
 *
 * @see ContextDev\Services\ContextDevClientService::search()
 *
 * @phpstan-import-type IndexVariants from \ContextDev\ContextDevSearchParams\Index
 * @phpstan-import-type IndexShape from \ContextDev\ContextDevSearchParams\Index
 * @phpstan-import-type SwarmShape from \ContextDev\ContextDevSearchParams\Swarm
 * @phpstan-import-type TimeoutOptsShape from \ContextDev\ContextDevSearchParams\TimeoutOpts
 *
 * @phpstan-type ContextDevSearchParamsShape = array{
 *   query: string,
 *   cursor?: string|null,
 *   index?: IndexShape|null,
 *   limit?: int|null,
 *   policies?: list<string>|null,
 *   swarm?: null|Swarm|SwarmShape,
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
     * What to search for, in plain language. Up to 500 characters, or 5000 in `ultra` mode.
     */
    #[Required]
    public string $query;

    /**
     * `next_cursor` from the previous page. Keep the same `query`, `index`, and `limit`. Not available on `web`, which returns every result in one page.
     */
    #[Optional]
    public ?string $cursor;

    /**
     * What to search: `web`, `news`, `scholar`, `people`, or `companies`, each with its own filters. Defaults to `web`.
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
     * IDs of access policies to apply. A URL must pass all of them. Access policies must be enabled for your organization.
     *
     * @var list<string>|null $policies
     */
    #[Optional(list: 'string')]
    public ?array $policies;

    /**
     * Return only results not yet claimed by this swarm in the last 24 hours. Requires authentication and is unavailable with zero data retention.
     */
    #[Optional]
    public ?Swarm $swarm;

    /**
     * Labels for this request. Filter usage and logs by them in the dashboard or with `GET /org/logs`.
     *
     * @var list<string>|null $tags
     */
    #[Optional(list: 'string')]
    public ?array $tags;

    /**
     * Time limit for the request. It fails with 408 when time runs out.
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
     * @param Swarm|SwarmShape|null $swarm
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
        Swarm|array|null $swarm = null,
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
        null !== $swarm && $self['swarm'] = $swarm;
        null !== $tags && $self['tags'] = $tags;
        null !== $timeoutOpts && $self['timeoutOpts'] = $timeoutOpts;
        null !== $zdr && $self['zdr'] = $zdr;

        return $self;
    }

    /**
     * What to search for, in plain language. Up to 500 characters, or 5000 in `ultra` mode.
     */
    public function withQuery(string $query): self
    {
        $self = clone $this;
        $self['query'] = $query;

        return $self;
    }

    /**
     * `next_cursor` from the previous page. Keep the same `query`, `index`, and `limit`. Not available on `web`, which returns every result in one page.
     */
    public function withCursor(string $cursor): self
    {
        $self = clone $this;
        $self['cursor'] = $cursor;

        return $self;
    }

    /**
     * What to search: `web`, `news`, `scholar`, `people`, or `companies`, each with its own filters. Defaults to `web`.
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
     * IDs of access policies to apply. A URL must pass all of them. Access policies must be enabled for your organization.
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
     * Return only results not yet claimed by this swarm in the last 24 hours. Requires authentication and is unavailable with zero data retention.
     *
     * @param Swarm|SwarmShape $swarm
     */
    public function withSwarm(Swarm|array $swarm): self
    {
        $self = clone $this;
        $self['swarm'] = $swarm;

        return $self;
    }

    /**
     * Labels for this request. Filter usage and logs by them in the dashboard or with `GET /org/logs`.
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
     * Time limit for the request. It fails with 408 when time runs out.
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
