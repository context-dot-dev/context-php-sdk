<?php

declare(strict_types=1);

namespace ContextDev\Web;

use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Concerns\SdkParams;
use ContextDev\Core\Contracts\BaseModel;
use ContextDev\Web\WebWebCrawlMdParams\Country;
use ContextDev\Web\WebWebCrawlMdParams\CustomProxy;
use ContextDev\Web\WebWebCrawlMdParams\IncludeFrames;
use ContextDev\Web\WebWebCrawlMdParams\IncludeFrames\UnionMember1;
use ContextDev\Web\WebWebCrawlMdParams\Pdf;
use ContextDev\Web\WebWebCrawlMdParams\SourcePreference;
use ContextDev\Web\WebWebCrawlMdParams\TimeoutOpts;
use ContextDev\Web\WebWebCrawlMdParams\Zdr;

/**
 * Give it one URL and get up to 500 pages back as clean Markdown. Control the crawl by depth, path, and subdomain. Need more? Batches crawl up to 100,000.
 *
 * @see ContextDev\Services\WebService::webCrawlMd()
 *
 * @phpstan-import-type IncludeFramesVariants from \ContextDev\Web\WebWebCrawlMdParams\IncludeFrames
 * @phpstan-import-type CustomProxyShape from \ContextDev\Web\WebWebCrawlMdParams\CustomProxy
 * @phpstan-import-type IncludeFramesShape from \ContextDev\Web\WebWebCrawlMdParams\IncludeFrames
 * @phpstan-import-type PdfShape from \ContextDev\Web\WebWebCrawlMdParams\Pdf
 * @phpstan-import-type TimeoutOptsShape from \ContextDev\Web\WebWebCrawlMdParams\TimeoutOpts
 *
 * @phpstan-type WebWebCrawlMdParamsShape = array{
 *   url: string,
 *   country?: null|Country|value-of<Country>,
 *   customProxy?: null|CustomProxy|CustomProxyShape,
 *   excludeSelectors?: list<string>|null,
 *   excludeURLRegex?: string|null,
 *   followSubdomains?: bool|null,
 *   includeFrames?: IncludeFramesShape|null,
 *   includeImages?: bool|null,
 *   includeLinks?: bool|null,
 *   includeSelectors?: list<string>|null,
 *   maxAgeMs?: int|null,
 *   maxDepth?: int|null,
 *   maxPages?: int|null,
 *   pdf?: null|Pdf|PdfShape,
 *   policies?: list<string>|null,
 *   settleAnimations?: bool|null,
 *   shortenBase64Images?: bool|null,
 *   sourcePreference?: list<SourcePreference|value-of<SourcePreference>>|null,
 *   stopAfterMs?: int|null,
 *   tags?: list<string>|null,
 *   timeoutOpts?: null|TimeoutOpts|TimeoutOptsShape,
 *   urlRegex?: string|null,
 *   useMainContentOnly?: bool|null,
 *   waitForMs?: int|null,
 *   zdr?: null|Zdr|value-of<Zdr>,
 * }
 */
final class WebWebCrawlMdParams implements BaseModel
{
    /** @use SdkModel<WebWebCrawlMdParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Start URL, including `http://` or `https://`.
     */
    #[Required]
    public string $url;

    /**
     * Country to fetch from, as an ISO 3166-1 alpha-2 code.
     *
     * @var value-of<Country>|null $country
     */
    #[Optional(enum: Country::class)]
    public ?string $country;

    /**
     * Your own HTTP proxy. Every page is fetched only through it, uncached. Can't be combined with `country`.
     */
    #[Optional]
    public ?CustomProxy $customProxy;

    /**
     * Remove elements matching these CSS selectors. Overrides `includeSelectors`.
     *
     * @var list<string>|null $excludeSelectors
     */
    #[Optional(list: 'string', nullable: true)]
    public ?array $excludeSelectors;

    /**
     * Skip URLs matching this regex, even when they match `urlRegex`. The start URL is always scraped.
     */
    #[Optional('excludeUrlRegex')]
    public ?string $excludeURLRegex;

    /**
     * Follow links to subdomains, such as `docs.example.com` from `example.com`.
     */
    #[Optional]
    public ?bool $followSubdomains;

    /**
     * Which iframes to include in each page's Markdown. `auto` includes the ones that hold page content and skips ads and widgets. `true` includes every iframe; `false` includes none.
     *
     * @var IncludeFramesVariants|null $includeFrames
     */
    #[Optional(union: IncludeFrames::class)]
    public bool|string|null $includeFrames;

    /**
     * Include image references in the Markdown (`html-conversion` only).
     */
    #[Optional]
    public ?bool $includeImages;

    /**
     * Keep link URLs in the Markdown (`html-conversion` only).
     */
    #[Optional]
    public ?bool $includeLinks;

    /**
     * Keep only elements matching these CSS selectors.
     *
     * @var list<string>|null $includeSelectors
     */
    #[Optional(list: 'string', nullable: true)]
    public ?array $includeSelectors;

    /**
     * Maximum age of a cached result, in milliseconds. `0` always fetches fresh. Defaults to 1 day.
     */
    #[Optional(nullable: true)]
    public ?int $maxAgeMs;

    /**
     * Maximum link depth from the start URL. `0` crawls only the start URL. Omit for no depth limit.
     */
    #[Optional]
    public ?int $maxDepth;

    /**
     * Maximum number of pages to crawl.
     */
    #[Optional]
    public ?int $maxPages;

    /**
     * Whether to parse PDFs and which pages to read.
     */
    #[Optional]
    public ?Pdf $pdf;

    /**
     * IDs of access policies to apply. A URL must pass all of them. Access policies must be enabled for your organization.
     *
     * @var list<string>|null $policies
     */
    #[Optional(list: 'string')]
    public ?array $policies;

    /**
     * Let CSS animations and transitions settle before reading each page.
     */
    #[Optional]
    public ?bool $settleAnimations;

    /**
     * Shorten inline base64 image data (`html-conversion` only).
     */
    #[Optional]
    public ?bool $shortenBase64Images;

    /**
     * Where to get the Markdown, in order of preference. `html-conversion` converts the page; `markdown-direct` uses Markdown the site publishes.
     *
     * @var list<value-of<SourcePreference>>|null $sourcePreference
     */
    #[Optional(list: SourcePreference::class)]
    public ?array $sourcePreference;

    /**
     * Time budget for the crawl, in milliseconds. When it runs out, you get the pages collected so far.
     */
    #[Optional]
    public ?int $stopAfterMs;

    /**
     * Labels for this request. Filter usage and logs by them in the dashboard or with `GET /org/logs`.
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
     * Only crawl URLs matching this regex.
     */
    #[Optional]
    public ?string $urlRegex;

    /**
     * Keep only the main content, without navigation, headers, footers, or sidebars.
     */
    #[Optional]
    public ?bool $useMainContentOnly;

    /**
     * Time to wait after each page loads, in milliseconds. `timeoutOpts.milliseconds` must be at least 10000 ms longer, or the request fails with `TIMEOUT_TOO_SHORT_FOR_WAIT`.
     */
    #[Optional(nullable: true)]
    public ?int $waitForMs;

    /**
     * `enabled` turns on zero data retention. Returns 403 `ZDR_NOT_ENABLED` unless your organization has ZDR.
     *
     * @var value-of<Zdr>|null $zdr
     */
    #[Optional(enum: Zdr::class)]
    public ?string $zdr;

    /**
     * `new WebWebCrawlMdParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * WebWebCrawlMdParams::with(url: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new WebWebCrawlMdParams)->withURL(...)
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
     * @param Country|value-of<Country>|null $country
     * @param CustomProxy|CustomProxyShape|null $customProxy
     * @param list<string>|null $excludeSelectors
     * @param IncludeFramesShape|null $includeFrames
     * @param list<string>|null $includeSelectors
     * @param Pdf|PdfShape|null $pdf
     * @param list<string>|null $policies
     * @param list<SourcePreference|value-of<SourcePreference>>|null $sourcePreference
     * @param list<string>|null $tags
     * @param TimeoutOpts|TimeoutOptsShape|null $timeoutOpts
     * @param Zdr|value-of<Zdr>|null $zdr
     */
    public static function with(
        string $url,
        Country|string|null $country = null,
        CustomProxy|array|null $customProxy = null,
        ?array $excludeSelectors = null,
        ?string $excludeURLRegex = null,
        ?bool $followSubdomains = null,
        bool|UnionMember1|string|null $includeFrames = null,
        ?bool $includeImages = null,
        ?bool $includeLinks = null,
        ?array $includeSelectors = null,
        ?int $maxAgeMs = null,
        ?int $maxDepth = null,
        ?int $maxPages = null,
        Pdf|array|null $pdf = null,
        ?array $policies = null,
        ?bool $settleAnimations = null,
        ?bool $shortenBase64Images = null,
        ?array $sourcePreference = null,
        ?int $stopAfterMs = null,
        ?array $tags = null,
        TimeoutOpts|array|null $timeoutOpts = null,
        ?string $urlRegex = null,
        ?bool $useMainContentOnly = null,
        ?int $waitForMs = null,
        Zdr|string|null $zdr = null,
    ): self {
        $self = new self;

        $self['url'] = $url;

        null !== $country && $self['country'] = $country;
        null !== $customProxy && $self['customProxy'] = $customProxy;
        null !== $excludeSelectors && $self['excludeSelectors'] = $excludeSelectors;
        null !== $excludeURLRegex && $self['excludeURLRegex'] = $excludeURLRegex;
        null !== $followSubdomains && $self['followSubdomains'] = $followSubdomains;
        null !== $includeFrames && $self['includeFrames'] = $includeFrames;
        null !== $includeImages && $self['includeImages'] = $includeImages;
        null !== $includeLinks && $self['includeLinks'] = $includeLinks;
        null !== $includeSelectors && $self['includeSelectors'] = $includeSelectors;
        null !== $maxAgeMs && $self['maxAgeMs'] = $maxAgeMs;
        null !== $maxDepth && $self['maxDepth'] = $maxDepth;
        null !== $maxPages && $self['maxPages'] = $maxPages;
        null !== $pdf && $self['pdf'] = $pdf;
        null !== $policies && $self['policies'] = $policies;
        null !== $settleAnimations && $self['settleAnimations'] = $settleAnimations;
        null !== $shortenBase64Images && $self['shortenBase64Images'] = $shortenBase64Images;
        null !== $sourcePreference && $self['sourcePreference'] = $sourcePreference;
        null !== $stopAfterMs && $self['stopAfterMs'] = $stopAfterMs;
        null !== $tags && $self['tags'] = $tags;
        null !== $timeoutOpts && $self['timeoutOpts'] = $timeoutOpts;
        null !== $urlRegex && $self['urlRegex'] = $urlRegex;
        null !== $useMainContentOnly && $self['useMainContentOnly'] = $useMainContentOnly;
        null !== $waitForMs && $self['waitForMs'] = $waitForMs;
        null !== $zdr && $self['zdr'] = $zdr;

        return $self;
    }

    /**
     * Start URL, including `http://` or `https://`.
     */
    public function withURL(string $url): self
    {
        $self = clone $this;
        $self['url'] = $url;

        return $self;
    }

    /**
     * Country to fetch from, as an ISO 3166-1 alpha-2 code.
     *
     * @param Country|value-of<Country> $country
     */
    public function withCountry(Country|string $country): self
    {
        $self = clone $this;
        $self['country'] = $country;

        return $self;
    }

    /**
     * Your own HTTP proxy. Every page is fetched only through it, uncached. Can't be combined with `country`.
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
     * Remove elements matching these CSS selectors. Overrides `includeSelectors`.
     *
     * @param list<string>|null $excludeSelectors
     */
    public function withExcludeSelectors(?array $excludeSelectors): self
    {
        $self = clone $this;
        $self['excludeSelectors'] = $excludeSelectors;

        return $self;
    }

    /**
     * Skip URLs matching this regex, even when they match `urlRegex`. The start URL is always scraped.
     */
    public function withExcludeURLRegex(string $excludeURLRegex): self
    {
        $self = clone $this;
        $self['excludeURLRegex'] = $excludeURLRegex;

        return $self;
    }

    /**
     * Follow links to subdomains, such as `docs.example.com` from `example.com`.
     */
    public function withFollowSubdomains(bool $followSubdomains): self
    {
        $self = clone $this;
        $self['followSubdomains'] = $followSubdomains;

        return $self;
    }

    /**
     * Which iframes to include in each page's Markdown. `auto` includes the ones that hold page content and skips ads and widgets. `true` includes every iframe; `false` includes none.
     *
     * @param IncludeFramesShape $includeFrames
     */
    public function withIncludeFrames(
        bool|UnionMember1|string $includeFrames
    ): self {
        $self = clone $this;
        $self['includeFrames'] = $includeFrames;

        return $self;
    }

    /**
     * Include image references in the Markdown (`html-conversion` only).
     */
    public function withIncludeImages(bool $includeImages): self
    {
        $self = clone $this;
        $self['includeImages'] = $includeImages;

        return $self;
    }

    /**
     * Keep link URLs in the Markdown (`html-conversion` only).
     */
    public function withIncludeLinks(bool $includeLinks): self
    {
        $self = clone $this;
        $self['includeLinks'] = $includeLinks;

        return $self;
    }

    /**
     * Keep only elements matching these CSS selectors.
     *
     * @param list<string>|null $includeSelectors
     */
    public function withIncludeSelectors(?array $includeSelectors): self
    {
        $self = clone $this;
        $self['includeSelectors'] = $includeSelectors;

        return $self;
    }

    /**
     * Maximum age of a cached result, in milliseconds. `0` always fetches fresh. Defaults to 1 day.
     */
    public function withMaxAgeMs(?int $maxAgeMs): self
    {
        $self = clone $this;
        $self['maxAgeMs'] = $maxAgeMs;

        return $self;
    }

    /**
     * Maximum link depth from the start URL. `0` crawls only the start URL. Omit for no depth limit.
     */
    public function withMaxDepth(int $maxDepth): self
    {
        $self = clone $this;
        $self['maxDepth'] = $maxDepth;

        return $self;
    }

    /**
     * Maximum number of pages to crawl.
     */
    public function withMaxPages(int $maxPages): self
    {
        $self = clone $this;
        $self['maxPages'] = $maxPages;

        return $self;
    }

    /**
     * Whether to parse PDFs and which pages to read.
     *
     * @param Pdf|PdfShape $pdf
     */
    public function withPdf(Pdf|array $pdf): self
    {
        $self = clone $this;
        $self['pdf'] = $pdf;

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
     * Let CSS animations and transitions settle before reading each page.
     */
    public function withSettleAnimations(bool $settleAnimations): self
    {
        $self = clone $this;
        $self['settleAnimations'] = $settleAnimations;

        return $self;
    }

    /**
     * Shorten inline base64 image data (`html-conversion` only).
     */
    public function withShortenBase64Images(bool $shortenBase64Images): self
    {
        $self = clone $this;
        $self['shortenBase64Images'] = $shortenBase64Images;

        return $self;
    }

    /**
     * Where to get the Markdown, in order of preference. `html-conversion` converts the page; `markdown-direct` uses Markdown the site publishes.
     *
     * @param list<SourcePreference|value-of<SourcePreference>> $sourcePreference
     */
    public function withSourcePreference(array $sourcePreference): self
    {
        $self = clone $this;
        $self['sourcePreference'] = $sourcePreference;

        return $self;
    }

    /**
     * Time budget for the crawl, in milliseconds. When it runs out, you get the pages collected so far.
     */
    public function withStopAfterMs(int $stopAfterMs): self
    {
        $self = clone $this;
        $self['stopAfterMs'] = $stopAfterMs;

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
     * Only crawl URLs matching this regex.
     */
    public function withURLRegex(string $urlRegex): self
    {
        $self = clone $this;
        $self['urlRegex'] = $urlRegex;

        return $self;
    }

    /**
     * Keep only the main content, without navigation, headers, footers, or sidebars.
     */
    public function withUseMainContentOnly(bool $useMainContentOnly): self
    {
        $self = clone $this;
        $self['useMainContentOnly'] = $useMainContentOnly;

        return $self;
    }

    /**
     * Time to wait after each page loads, in milliseconds. `timeoutOpts.milliseconds` must be at least 10000 ms longer, or the request fails with `TIMEOUT_TOO_SHORT_FOR_WAIT`.
     */
    public function withWaitForMs(?int $waitForMs): self
    {
        $self = clone $this;
        $self['waitForMs'] = $waitForMs;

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
