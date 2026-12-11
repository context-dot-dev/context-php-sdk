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
use ContextDev\Web\WebScrapeParams\TimeoutOpts;
use ContextDev\Web\WebScrapeParams\Zdr;

/**
 * Turn any URL into Markdown, HTML, a screenshot, images, raw bytes, parsed fields, product data, highlights, or schema-matched JSON in one request. Choose the outputs in `formats`; each one succeeds or fails on its own. Add `formats.changes` to learn whether a page changed since your last scrape. Handles PDF, Word, Excel, PowerPoint, and 40 other file formats.
 *
 * Basic Markdown and HTML scrapes also work without an API key, with rate limits. Other outputs and options need an API key.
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
 * @phpstan-import-type TimeoutOptsShape from \ContextDev\Web\WebScrapeParams\TimeoutOpts
 *
 * @phpstan-type WebScrapeParamsShape = array{
 *   url: string,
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
     * Options for the `changes` output. Requires `formats.changes: true`.
     */
    #[Optional]
    public ?ChangesParams $changesParams;

    /**
     * Outputs to return. Set at least one to `true`. Defaults to Markdown only (`{ "markdown": true }`) when omitted.
     */
    #[Optional]
    public ?Formats $formats;

    /**
     * Query for the `highlights` output. Required when `formats.highlights` is `true`, and allowed only then.
     */
    #[Optional]
    public ?HighlightsParams $highlightsParams;

    /**
     * Options for the `images` output. Requires `formats.images: true`.
     */
    #[Optional]
    public ?ImageParams $imageParams;

    /**
     * Schema and instructions for the `json` output. Required when `formats.json` is `true`, and allowed only then.
     */
    #[Optional]
    public ?JsonParams $jsonParams;

    /**
     * Options for the `markdown` output. Requires `formats.markdown: true`.
     */
    #[Optional]
    public ?MarkdownParams $markdownParams;

    /**
     * Maximum age of a cached result, in milliseconds. `0` always fetches fresh. Defaults to 3 days (259200000 ms). Maximum: 1 year (31536000000 ms).
     */
    #[Optional]
    public ?int $maxAgeMs;

    /**
     * URL patterns for the `network` output. Required when `formats.network` is `true`, and allowed only then.
     */
    #[Optional]
    public ?NetworkParams $networkParams;

    /**
     * Custom rules or a prebuilt parser for the `parsed` output. Required when `formats.parse` is `true`, and allowed only then.
     *
     * @var ParseParamsVariants|null $parseParams
     */
    #[Optional]
    public UnionMember0|UnionMember1|null $parseParams;

    /**
     * Access policy IDs to apply; each URL must pass all of them. Requires access policies enabled for your organization; otherwise returns `ACCESS_POLICIES_NOT_ENABLED`.
     *
     * @var list<string>|null $policies
     */
    #[Optional(list: 'string')]
    public ?array $policies;

    /**
     * Options for the `product` output. Requires `formats.product: true`.
     */
    #[Optional]
    public ?ProductParams $productParams;

    /**
     * Options for the `screenshot` output. Requires `formats.screenshot: true`.
     */
    #[Optional]
    public ?ScreenshotParams $screenshotParams;

    /**
     * Browser and content settings shared by all outputs.
     */
    #[Optional]
    public ?SharedParams $sharedParams;

    /**
     * Labels for this request. Filter usage and request logs by them in the dashboard or with `GET /org/logs`.
     *
     * @var list<string>|null $tags
     */
    #[Optional(list: 'string')]
    public ?array $tags;

    /**
     * Request deadline and what to return when it passes.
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
     * @param list<string>|null $tags
     * @param TimeoutOpts|TimeoutOptsShape|null $timeoutOpts
     * @param Zdr|value-of<Zdr>|null $zdr
     */
    public static function with(
        string $url,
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
        ?array $tags = null,
        TimeoutOpts|array|null $timeoutOpts = null,
        Zdr|string|null $zdr = null,
    ): self {
        $self = new self;

        $self['url'] = $url;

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
     * Options for the `changes` output. Requires `formats.changes: true`.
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
     * Outputs to return. Set at least one to `true`. Defaults to Markdown only (`{ "markdown": true }`) when omitted.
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
     * Query for the `highlights` output. Required when `formats.highlights` is `true`, and allowed only then.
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
     * Options for the `images` output. Requires `formats.images: true`.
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
     * Schema and instructions for the `json` output. Required when `formats.json` is `true`, and allowed only then.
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
     * Options for the `markdown` output. Requires `formats.markdown: true`.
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
     * Maximum age of a cached result, in milliseconds. `0` always fetches fresh. Defaults to 3 days (259200000 ms). Maximum: 1 year (31536000000 ms).
     */
    public function withMaxAgeMs(int $maxAgeMs): self
    {
        $self = clone $this;
        $self['maxAgeMs'] = $maxAgeMs;

        return $self;
    }

    /**
     * URL patterns for the `network` output. Required when `formats.network` is `true`, and allowed only then.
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
     * Custom rules or a prebuilt parser for the `parsed` output. Required when `formats.parse` is `true`, and allowed only then.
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
     * Options for the `product` output. Requires `formats.product: true`.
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
     * Options for the `screenshot` output. Requires `formats.screenshot: true`.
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
     * Browser and content settings shared by all outputs.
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
     * Request deadline and what to return when it passes.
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
