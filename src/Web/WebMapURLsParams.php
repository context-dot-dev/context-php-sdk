<?php

declare(strict_types=1);

namespace ContextDev\Web;

use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Concerns\SdkParams;
use ContextDev\Core\Contracts\BaseModel;
use ContextDev\Web\WebMapURLsParams\CustomProxy;
use ContextDev\Web\WebMapURLsParams\TimeoutOpts;
use ContextDev\Web\WebMapURLsParams\Zdr;

/**
 * Map up to 100,000 URLs on a site in one call, with titles, descriptions, keywords, and language. Filter by regex or rank by topic.
 *
 * Newly discovered URLs can lack metadata.
 *
 * @see ContextDev\Services\WebService::mapUrls()
 *
 * @phpstan-import-type CustomProxyShape from \ContextDev\Web\WebMapURLsParams\CustomProxy
 * @phpstan-import-type TimeoutOptsShape from \ContextDev\Web\WebMapURLsParams\TimeoutOpts
 *
 * @phpstan-type WebMapURLsParamsShape = array{
 *   domain: string,
 *   customProxy?: null|CustomProxy|CustomProxyShape,
 *   excludeURLRegex?: string|null,
 *   headers?: array<string,string>|null,
 *   includeSubdomains?: bool|null,
 *   maxAgeMs?: int|null,
 *   maxLinks?: int|null,
 *   policies?: list<string>|null,
 *   search?: string|null,
 *   sitemapURL?: string|null,
 *   tags?: list<string>|null,
 *   timeoutOpts?: null|TimeoutOpts|TimeoutOptsShape,
 *   urlRegex?: string|null,
 *   zdr?: null|Zdr|value-of<Zdr>,
 * }
 */
final class WebMapURLsParams implements BaseModel
{
    /** @use SdkModel<WebMapURLsParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Domain to map, such as `stripe.com`.
     */
    #[Required]
    public string $domain;

    /**
     * Your own HTTP proxy. The site is fetched only through it, uncached.
     */
    #[Optional]
    public ?CustomProxy $customProxy;

    /**
     * Leave out URLs matching this regex, even when they match `urlRegex`.
     */
    #[Optional]
    public ?string $excludeURLRegex;

    /**
     * HTTP headers to send to the site. Credentials such as `Cookie` or `Authorization` skip the cache.
     *
     * @var array<string,string>|null $headers
     */
    #[Optional(map: 'string')]
    public ?array $headers;

    /**
     * Include URLs on subdomains.
     */
    #[Optional]
    public ?bool $includeSubdomains;

    /**
     * Maximum age of a cached result, in milliseconds. `0` always fetches fresh. Defaults to 2 days.
     */
    #[Optional(nullable: true)]
    public ?int $maxAgeMs;

    /**
     * Maximum number of URLs to return.
     */
    #[Optional]
    public ?int $maxLinks;

    /**
     * Comma-separated IDs of access policies to apply. A URL must pass all of them. Access policies must be enabled for your organization.
     *
     * @var list<string>|null $policies
     */
    #[Optional(list: 'string')]
    public ?array $policies;

    /**
     * Topic or phrase to look for. Returns matching URLs, most relevant first. Adds 1 credit.
     */
    #[Optional]
    public ?string $search;

    /**
     * Use this sitemap instead of discovering one. Must be on the domain or a subdomain.
     */
    #[Optional]
    public ?string $sitemapURL;

    /**
     * Comma-separated labels, such as `production,team-alpha`. Filter usage and logs by them.
     *
     * @var list<string>|null $tags
     */
    #[Optional(list: 'string')]
    public ?array $tags;

    /**
     * How long to wait, and what to return when time runs out.
     */
    #[Optional]
    public ?TimeoutOpts $timeoutOpts;

    /**
     * Only return URLs matching this regex. Only matches count toward `maxLinks`.
     */
    #[Optional]
    public ?string $urlRegex;

    /**
     * `enabled` turns on zero data retention. Returns 403 `ZDR_NOT_ENABLED` unless your organization has ZDR.
     *
     * @var value-of<Zdr>|null $zdr
     */
    #[Optional(enum: Zdr::class)]
    public ?string $zdr;

    /**
     * `new WebMapURLsParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * WebMapURLsParams::with(domain: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new WebMapURLsParams)->withDomain(...)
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
     * @param CustomProxy|CustomProxyShape|null $customProxy
     * @param array<string,string>|null $headers
     * @param list<string>|null $policies
     * @param list<string>|null $tags
     * @param TimeoutOpts|TimeoutOptsShape|null $timeoutOpts
     * @param Zdr|value-of<Zdr>|null $zdr
     */
    public static function with(
        string $domain,
        CustomProxy|array|null $customProxy = null,
        ?string $excludeURLRegex = null,
        ?array $headers = null,
        ?bool $includeSubdomains = null,
        ?int $maxAgeMs = null,
        ?int $maxLinks = null,
        ?array $policies = null,
        ?string $search = null,
        ?string $sitemapURL = null,
        ?array $tags = null,
        TimeoutOpts|array|null $timeoutOpts = null,
        ?string $urlRegex = null,
        Zdr|string|null $zdr = null,
    ): self {
        $self = new self;

        $self['domain'] = $domain;

        null !== $customProxy && $self['customProxy'] = $customProxy;
        null !== $excludeURLRegex && $self['excludeURLRegex'] = $excludeURLRegex;
        null !== $headers && $self['headers'] = $headers;
        null !== $includeSubdomains && $self['includeSubdomains'] = $includeSubdomains;
        null !== $maxAgeMs && $self['maxAgeMs'] = $maxAgeMs;
        null !== $maxLinks && $self['maxLinks'] = $maxLinks;
        null !== $policies && $self['policies'] = $policies;
        null !== $search && $self['search'] = $search;
        null !== $sitemapURL && $self['sitemapURL'] = $sitemapURL;
        null !== $tags && $self['tags'] = $tags;
        null !== $timeoutOpts && $self['timeoutOpts'] = $timeoutOpts;
        null !== $urlRegex && $self['urlRegex'] = $urlRegex;
        null !== $zdr && $self['zdr'] = $zdr;

        return $self;
    }

    /**
     * Domain to map, such as `stripe.com`.
     */
    public function withDomain(string $domain): self
    {
        $self = clone $this;
        $self['domain'] = $domain;

        return $self;
    }

    /**
     * Your own HTTP proxy. The site is fetched only through it, uncached.
     *
     * @param CustomProxy|CustomProxyShape $customProxy
     */
    public function withCustomProxy(CustomProxy|array $customProxy): self
    {
        $self = clone $this;
        $self['customProxy'] = $customProxy;

        return $self;
    }

    /**
     * Leave out URLs matching this regex, even when they match `urlRegex`.
     */
    public function withExcludeURLRegex(string $excludeURLRegex): self
    {
        $self = clone $this;
        $self['excludeURLRegex'] = $excludeURLRegex;

        return $self;
    }

    /**
     * HTTP headers to send to the site. Credentials such as `Cookie` or `Authorization` skip the cache.
     *
     * @param array<string,string> $headers
     */
    public function withHeaders(array $headers): self
    {
        $self = clone $this;
        $self['headers'] = $headers;

        return $self;
    }

    /**
     * Include URLs on subdomains.
     */
    public function withIncludeSubdomains(bool $includeSubdomains): self
    {
        $self = clone $this;
        $self['includeSubdomains'] = $includeSubdomains;

        return $self;
    }

    /**
     * Maximum age of a cached result, in milliseconds. `0` always fetches fresh. Defaults to 2 days.
     */
    public function withMaxAgeMs(?int $maxAgeMs): self
    {
        $self = clone $this;
        $self['maxAgeMs'] = $maxAgeMs;

        return $self;
    }

    /**
     * Maximum number of URLs to return.
     */
    public function withMaxLinks(int $maxLinks): self
    {
        $self = clone $this;
        $self['maxLinks'] = $maxLinks;

        return $self;
    }

    /**
     * Comma-separated IDs of access policies to apply. A URL must pass all of them. Access policies must be enabled for your organization.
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
     * Topic or phrase to look for. Returns matching URLs, most relevant first. Adds 1 credit.
     */
    public function withSearch(string $search): self
    {
        $self = clone $this;
        $self['search'] = $search;

        return $self;
    }

    /**
     * Use this sitemap instead of discovering one. Must be on the domain or a subdomain.
     */
    public function withSitemapURL(string $sitemapURL): self
    {
        $self = clone $this;
        $self['sitemapURL'] = $sitemapURL;

        return $self;
    }

    /**
     * Comma-separated labels, such as `production,team-alpha`. Filter usage and logs by them.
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
     * How long to wait, and what to return when time runs out.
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
     * Only return URLs matching this regex. Only matches count toward `maxLinks`.
     */
    public function withURLRegex(string $urlRegex): self
    {
        $self = clone $this;
        $self['urlRegex'] = $urlRegex;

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
