<?php

declare(strict_types=1);

namespace ContextDev\Web;

use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Concerns\SdkParams;
use ContextDev\Core\Contracts\BaseModel;
use ContextDev\Web\WebScrapeParams\ChangesParams;
use ContextDev\Web\WebScrapeParams\Formats;
use ContextDev\Web\WebScrapeParams\HighlightsParams;
use ContextDev\Web\WebScrapeParams\ImageParams;
use ContextDev\Web\WebScrapeParams\JsonParams;
use ContextDev\Web\WebScrapeParams\MarkdownParams;
use ContextDev\Web\WebScrapeParams\NetworkParams;
use ContextDev\Web\WebScrapeParams\ParseParams\UnionMember0;
use ContextDev\Web\WebScrapeParams\ParseParams\UnionMember1;
use ContextDev\Web\WebScrapeParams\ProductParams;
use ContextDev\Web\WebScrapeParams\ScreenshotParams;
use ContextDev\Web\WebScrapeParams\SharedParams;
use ContextDev\Web\WebScrapeParams\Swarm;
use ContextDev\Web\WebScrapeParams\TimeoutOpts;
use ContextDev\Web\WebScrapeParams\Zdr;

/**
 * Get HTML, Markdown, screenshots, images, bytes, and structured fields in one request. PDFs, DOCX, Excel, and 40+ other file types supported.
 *
 * Basic HTML and Markdown scrapes work without an API key, with rate limits.
 *
 * If a browser action fails or is skipped, the server still returns and bills for any requested `formats.html` or `formats.screenshot` capture it can deliver. Normal burst pricing applies. Check `isPartial` and `actionsApplied` to confirm what ran. Omit both formats to avoid receiving and paying for a partial capture.
 *
 * @see ContextDev\Services\WebService::scrape()
 *
 * @phpstan-import-type ParseParamsVariants from \ContextDev\Web\WebScrapeParams\ParseParams
 * @phpstan-import-type ChangesParamsShape from \ContextDev\Web\WebScrapeParams\ChangesParams
 * @phpstan-import-type FormatsShape from \ContextDev\Web\WebScrapeParams\Formats
 * @phpstan-import-type HighlightsParamsShape from \ContextDev\Web\WebScrapeParams\HighlightsParams
 * @phpstan-import-type ImageParamsShape from \ContextDev\Web\WebScrapeParams\ImageParams
 * @phpstan-import-type JsonParamsShape from \ContextDev\Web\WebScrapeParams\JsonParams
 * @phpstan-import-type MarkdownParamsShape from \ContextDev\Web\WebScrapeParams\MarkdownParams
 * @phpstan-import-type NetworkParamsShape from \ContextDev\Web\WebScrapeParams\NetworkParams
 * @phpstan-import-type ParseParamsShape from \ContextDev\Web\WebScrapeParams\ParseParams
 * @phpstan-import-type ProductParamsShape from \ContextDev\Web\WebScrapeParams\ProductParams
 * @phpstan-import-type ScreenshotParamsShape from \ContextDev\Web\WebScrapeParams\ScreenshotParams
 * @phpstan-import-type SharedParamsShape from \ContextDev\Web\WebScrapeParams\SharedParams
 * @phpstan-import-type SwarmShape from \ContextDev\Web\WebScrapeParams\Swarm
 * @phpstan-import-type TimeoutOptsShape from \ContextDev\Web\WebScrapeParams\TimeoutOpts
 *
 * @phpstan-type WebScrapeParamsShape = array{
 *   url: string,
 *   allowPartialFormats?: bool|null,
 *   changesParams?: null|ChangesParams|ChangesParamsShape,
 *   formats?: null|Formats|FormatsShape,
 *   highlightsParams?: null|HighlightsParams|HighlightsParamsShape,
 *   imageParams?: null|ImageParams|ImageParamsShape,
 *   jsonParams?: null|JsonParams|JsonParamsShape,
 *   markdownParams?: null|MarkdownParams|MarkdownParamsShape,
 *   maxAgeMs?: int|null,
 *   networkParams?: null|NetworkParams|NetworkParamsShape,
 *   parseParams?: ParseParamsShape|null,
 *   policies?: list<string>|null,
 *   productParams?: null|ProductParams|ProductParamsShape,
 *   screenshotParams?: null|ScreenshotParams|ScreenshotParamsShape,
 *   sharedParams?: null|SharedParams|SharedParamsShape,
 *   swarm?: null|Swarm|SwarmShape,
 *   tags?: list<string>|null,
 *   timeoutOpts?: null|TimeoutOpts|TimeoutOptsShape,
 *   zdr?: null|Zdr|value-of<Zdr>,
 * }
 */
final class WebScrapeParams implements BaseModel
{
    /** @use SdkModel<WebScrapeParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Public HTTP or HTTPS URL to scrape.
     */
    #[Required]
    public string $url;

    /**
     * When keyless, return requested Markdown, HTML or custom parse results and report a per-output error for screenshots, images, bytes, JSON, highlights or product data. Requires at least one supported output. Other restrictions and authenticated requests are unchanged.
     */
    #[Optional]
    public ?bool $allowPartialFormats;

    /**
     * Options for the `changes` output. Use with `formats.changes: true`.
     */
    #[Optional]
    public ?ChangesParams $changesParams;

    /**
     * Outputs to return. Turn on as many as you need in one request. Defaults to Markdown (`{ "markdown": true }`).
     */
    #[Optional]
    public ?Formats $formats;

    /**
     * Query for the `highlights` output. Required with `formats.highlights: true`.
     */
    #[Optional]
    public ?HighlightsParams $highlightsParams;

    /**
     * Options for the `images` output. Use with `formats.images: true`.
     */
    #[Optional]
    public ?ImageParams $imageParams;

    /**
     * Schema and instructions for the `json` output. Required with `formats.json: true`.
     */
    #[Optional]
    public ?JsonParams $jsonParams;

    /**
     * Options for the `markdown` output. Use with `formats.markdown: true`.
     */
    #[Optional]
    public ?MarkdownParams $markdownParams;

    /**
     * Maximum age of a cached result, in milliseconds. `0` always fetches fresh. Defaults to 3 days.
     */
    #[Optional]
    public ?int $maxAgeMs;

    /**
     * URL patterns for the `network` output. Required with `formats.network: true`.
     */
    #[Optional]
    public ?NetworkParams $networkParams;

    /**
     * Your own CSS rules or a prebuilt parser, for the `parsed` output. Required with `formats.parse: true`.
     *
     * @var ParseParamsVariants|null $parseParams
     */
    #[Optional]
    public UnionMember0|UnionMember1|null $parseParams;

    /**
     * IDs of access policies to apply. A URL must pass all of them. Access policies must be enabled for your organization.
     *
     * @var list<string>|null $policies
     */
    #[Optional(list: 'string')]
    public ?array $policies;

    /**
     * Options for the `product` output. Use with `formats.product: true`.
     */
    #[Optional]
    public ?ProductParams $productParams;

    /**
     * Options for the `screenshot` output. Use with `formats.screenshot: true`.
     */
    #[Optional]
    public ?ScreenshotParams $screenshotParams;

    /**
     * Browser and content settings for every output.
     */
    #[Optional]
    public ?SharedParams $sharedParams;

    /**
     * Reuse equivalent successful public scrapes at no additional charge for up to 24 hours, subject to maxAgeMs. Requires authentication. Unavailable with ZDR, credentials, custom proxies, actions, network capture or change detection.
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
     * How long to wait, and what to return when time runs out.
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
     * `new WebScrapeParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * WebScrapeParams::with(url: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new WebScrapeParams)->withURL(...)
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
     * @param ChangesParams|ChangesParamsShape|null $changesParams
     * @param Formats|FormatsShape|null $formats
     * @param HighlightsParams|HighlightsParamsShape|null $highlightsParams
     * @param ImageParams|ImageParamsShape|null $imageParams
     * @param JsonParams|JsonParamsShape|null $jsonParams
     * @param MarkdownParams|MarkdownParamsShape|null $markdownParams
     * @param NetworkParams|NetworkParamsShape|null $networkParams
     * @param ParseParamsShape|null $parseParams
     * @param list<string>|null $policies
     * @param ProductParams|ProductParamsShape|null $productParams
     * @param ScreenshotParams|ScreenshotParamsShape|null $screenshotParams
     * @param SharedParams|SharedParamsShape|null $sharedParams
     * @param Swarm|SwarmShape|null $swarm
     * @param list<string>|null $tags
     * @param TimeoutOpts|TimeoutOptsShape|null $timeoutOpts
     * @param Zdr|value-of<Zdr>|null $zdr
     */
    public static function with(
        string $url,
        ?bool $allowPartialFormats = null,
        ChangesParams|array|null $changesParams = null,
        Formats|array|null $formats = null,
        HighlightsParams|array|null $highlightsParams = null,
        ImageParams|array|null $imageParams = null,
        JsonParams|array|null $jsonParams = null,
        MarkdownParams|array|null $markdownParams = null,
        ?int $maxAgeMs = null,
        NetworkParams|array|null $networkParams = null,
        UnionMember0|array|UnionMember1|null $parseParams = null,
        ?array $policies = null,
        ProductParams|array|null $productParams = null,
        ScreenshotParams|array|null $screenshotParams = null,
        SharedParams|array|null $sharedParams = null,
        Swarm|array|null $swarm = null,
        ?array $tags = null,
        TimeoutOpts|array|null $timeoutOpts = null,
        Zdr|string|null $zdr = null,
    ): self {
        $self = new self;

        $self['url'] = $url;

        null !== $allowPartialFormats && $self['allowPartialFormats'] = $allowPartialFormats;
        null !== $changesParams && $self['changesParams'] = $changesParams;
        null !== $formats && $self['formats'] = $formats;
        null !== $highlightsParams && $self['highlightsParams'] = $highlightsParams;
        null !== $imageParams && $self['imageParams'] = $imageParams;
        null !== $jsonParams && $self['jsonParams'] = $jsonParams;
        null !== $markdownParams && $self['markdownParams'] = $markdownParams;
        null !== $maxAgeMs && $self['maxAgeMs'] = $maxAgeMs;
        null !== $networkParams && $self['networkParams'] = $networkParams;
        null !== $parseParams && $self['parseParams'] = $parseParams;
        null !== $policies && $self['policies'] = $policies;
        null !== $productParams && $self['productParams'] = $productParams;
        null !== $screenshotParams && $self['screenshotParams'] = $screenshotParams;
        null !== $sharedParams && $self['sharedParams'] = $sharedParams;
        null !== $swarm && $self['swarm'] = $swarm;
        null !== $tags && $self['tags'] = $tags;
        null !== $timeoutOpts && $self['timeoutOpts'] = $timeoutOpts;
        null !== $zdr && $self['zdr'] = $zdr;

        return $self;
    }

    /**
     * Public HTTP or HTTPS URL to scrape.
     */
    public function withURL(string $url): self
    {
        $self = clone $this;
        $self['url'] = $url;

        return $self;
    }

    /**
     * When keyless, return requested Markdown, HTML or custom parse results and report a per-output error for screenshots, images, bytes, JSON, highlights or product data. Requires at least one supported output. Other restrictions and authenticated requests are unchanged.
     */
    public function withAllowPartialFormats(bool $allowPartialFormats): self
    {
        $self = clone $this;
        $self['allowPartialFormats'] = $allowPartialFormats;

        return $self;
    }

    /**
     * Options for the `changes` output. Use with `formats.changes: true`.
     *
     * @param ChangesParams|ChangesParamsShape $changesParams
     */
    public function withChangesParams(ChangesParams|array $changesParams): self
    {
        $self = clone $this;
        $self['changesParams'] = $changesParams;

        return $self;
    }

    /**
     * Outputs to return. Turn on as many as you need in one request. Defaults to Markdown (`{ "markdown": true }`).
     *
     * @param Formats|FormatsShape $formats
     */
    public function withFormats(Formats|array $formats): self
    {
        $self = clone $this;
        $self['formats'] = $formats;

        return $self;
    }

    /**
     * Query for the `highlights` output. Required with `formats.highlights: true`.
     *
     * @param HighlightsParams|HighlightsParamsShape $highlightsParams
     */
    public function withHighlightsParams(
        HighlightsParams|array $highlightsParams
    ): self {
        $self = clone $this;
        $self['highlightsParams'] = $highlightsParams;

        return $self;
    }

    /**
     * Options for the `images` output. Use with `formats.images: true`.
     *
     * @param ImageParams|ImageParamsShape $imageParams
     */
    public function withImageParams(ImageParams|array $imageParams): self
    {
        $self = clone $this;
        $self['imageParams'] = $imageParams;

        return $self;
    }

    /**
     * Schema and instructions for the `json` output. Required with `formats.json: true`.
     *
     * @param JsonParams|JsonParamsShape $jsonParams
     */
    public function withJsonParams(JsonParams|array $jsonParams): self
    {
        $self = clone $this;
        $self['jsonParams'] = $jsonParams;

        return $self;
    }

    /**
     * Options for the `markdown` output. Use with `formats.markdown: true`.
     *
     * @param MarkdownParams|MarkdownParamsShape $markdownParams
     */
    public function withMarkdownParams(
        MarkdownParams|array $markdownParams
    ): self {
        $self = clone $this;
        $self['markdownParams'] = $markdownParams;

        return $self;
    }

    /**
     * Maximum age of a cached result, in milliseconds. `0` always fetches fresh. Defaults to 3 days.
     */
    public function withMaxAgeMs(int $maxAgeMs): self
    {
        $self = clone $this;
        $self['maxAgeMs'] = $maxAgeMs;

        return $self;
    }

    /**
     * URL patterns for the `network` output. Required with `formats.network: true`.
     *
     * @param NetworkParams|NetworkParamsShape $networkParams
     */
    public function withNetworkParams(NetworkParams|array $networkParams): self
    {
        $self = clone $this;
        $self['networkParams'] = $networkParams;

        return $self;
    }

    /**
     * Your own CSS rules or a prebuilt parser, for the `parsed` output. Required with `formats.parse: true`.
     *
     * @param ParseParamsShape $parseParams
     */
    public function withParseParams(
        UnionMember0|array|UnionMember1 $parseParams
    ): self {
        $self = clone $this;
        $self['parseParams'] = $parseParams;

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
     * Options for the `product` output. Use with `formats.product: true`.
     *
     * @param ProductParams|ProductParamsShape $productParams
     */
    public function withProductParams(ProductParams|array $productParams): self
    {
        $self = clone $this;
        $self['productParams'] = $productParams;

        return $self;
    }

    /**
     * Options for the `screenshot` output. Use with `formats.screenshot: true`.
     *
     * @param ScreenshotParams|ScreenshotParamsShape $screenshotParams
     */
    public function withScreenshotParams(
        ScreenshotParams|array $screenshotParams
    ): self {
        $self = clone $this;
        $self['screenshotParams'] = $screenshotParams;

        return $self;
    }

    /**
     * Browser and content settings for every output.
     *
     * @param SharedParams|SharedParamsShape $sharedParams
     */
    public function withSharedParams(SharedParams|array $sharedParams): self
    {
        $self = clone $this;
        $self['sharedParams'] = $sharedParams;

        return $self;
    }

    /**
     * Reuse equivalent successful public scrapes at no additional charge for up to 24 hours, subject to maxAgeMs. Requires authentication. Unavailable with ZDR, credentials, custom proxies, actions, network capture or change detection.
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
