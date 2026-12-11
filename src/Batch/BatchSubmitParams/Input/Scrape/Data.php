<?php

declare(strict_types=1);

namespace ContextDev\Batch\BatchSubmitParams\Input\Scrape;

use ContextDev\Batch\BatchSubmitParams\Input\Scrape\Data\ChangesParams;
use ContextDev\Batch\BatchSubmitParams\Input\Scrape\Data\Formats;
use ContextDev\Batch\BatchSubmitParams\Input\Scrape\Data\HighlightsParams;
use ContextDev\Batch\BatchSubmitParams\Input\Scrape\Data\ImageParams;
use ContextDev\Batch\BatchSubmitParams\Input\Scrape\Data\JsonParams;
use ContextDev\Batch\BatchSubmitParams\Input\Scrape\Data\MarkdownParams;
use ContextDev\Batch\BatchSubmitParams\Input\Scrape\Data\NetworkParams;
use ContextDev\Batch\BatchSubmitParams\Input\Scrape\Data\ParseParams\UnionMember0;
use ContextDev\Batch\BatchSubmitParams\Input\Scrape\Data\ParseParams\UnionMember1;
use ContextDev\Batch\BatchSubmitParams\Input\Scrape\Data\ProductParams;
use ContextDev\Batch\BatchSubmitParams\Input\Scrape\Data\ScreenshotParams;
use ContextDev\Batch\BatchSubmitParams\Input\Scrape\Data\SharedParams;
use ContextDev\Batch\BatchSubmitParams\Input\Scrape\Data\TimeoutOpts;
use ContextDev\Batch\BatchSubmitParams\Input\Scrape\Data\URL;
use ContextDev\Batch\BatchSubmitParams\Input\Scrape\Data\Zdr;
use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * The same formats and options as `POST /web/scrape`, with `urls` in place of `url`. Options apply to every page.
 *
 * @phpstan-import-type ParseParamsVariants from \ContextDev\Batch\BatchSubmitParams\Input\Scrape\Data\ParseParams
 * @phpstan-import-type FormatsShape from \ContextDev\Batch\BatchSubmitParams\Input\Scrape\Data\Formats
 * @phpstan-import-type URLShape from \ContextDev\Batch\BatchSubmitParams\Input\Scrape\Data\URL
 * @phpstan-import-type ChangesParamsShape from \ContextDev\Batch\BatchSubmitParams\Input\Scrape\Data\ChangesParams
 * @phpstan-import-type HighlightsParamsShape from \ContextDev\Batch\BatchSubmitParams\Input\Scrape\Data\HighlightsParams
 * @phpstan-import-type ImageParamsShape from \ContextDev\Batch\BatchSubmitParams\Input\Scrape\Data\ImageParams
 * @phpstan-import-type JsonParamsShape from \ContextDev\Batch\BatchSubmitParams\Input\Scrape\Data\JsonParams
 * @phpstan-import-type MarkdownParamsShape from \ContextDev\Batch\BatchSubmitParams\Input\Scrape\Data\MarkdownParams
 * @phpstan-import-type NetworkParamsShape from \ContextDev\Batch\BatchSubmitParams\Input\Scrape\Data\NetworkParams
 * @phpstan-import-type ParseParamsShape from \ContextDev\Batch\BatchSubmitParams\Input\Scrape\Data\ParseParams
 * @phpstan-import-type ProductParamsShape from \ContextDev\Batch\BatchSubmitParams\Input\Scrape\Data\ProductParams
 * @phpstan-import-type ScreenshotParamsShape from \ContextDev\Batch\BatchSubmitParams\Input\Scrape\Data\ScreenshotParams
 * @phpstan-import-type SharedParamsShape from \ContextDev\Batch\BatchSubmitParams\Input\Scrape\Data\SharedParams
 * @phpstan-import-type TimeoutOptsShape from \ContextDev\Batch\BatchSubmitParams\Input\Scrape\Data\TimeoutOpts
 *
 * @phpstan-type DataShape = array{
 *   formats: Formats|FormatsShape,
 *   urls: list<URL|URLShape>,
 *   changesParams?: null|ChangesParams|ChangesParamsShape,
 *   highlightsParams?: null|HighlightsParams|HighlightsParamsShape,
 *   imageParams?: null|ImageParams|ImageParamsShape,
 *   jsonParams?: null|JsonParams|JsonParamsShape,
 *   markdownParams?: null|MarkdownParams|MarkdownParamsShape,
 *   maxAgeMs?: int|null,
 *   networkParams?: null|NetworkParams|NetworkParamsShape,
 *   parseParams?: ParseParamsShape|null,
 *   productParams?: null|ProductParams|ProductParamsShape,
 *   screenshotParams?: null|ScreenshotParams|ScreenshotParamsShape,
 *   sharedParams?: null|SharedParams|SharedParamsShape,
 *   tags?: list<string>|null,
 *   timeoutOpts?: null|TimeoutOpts|TimeoutOptsShape,
 *   zdr?: null|Zdr|value-of<Zdr>,
 * }
 */
final class Data implements BaseModel
{
    /** @use SdkModel<DataShape> */
    use SdkModel;

    /**
     * Outputs to return. Set at least one to `true`.
     */
    #[Required]
    public Formats $formats;

    /**
     * Pages to scrape, up to 100,000.
     *
     * @var list<URL> $urls
     */
    #[Required(list: URL::class)]
    public array $urls;

    /**
     * Options for the `changes` output. Requires `formats.changes: true`.
     */
    #[Optional]
    public ?ChangesParams $changesParams;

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
     * Time limit for each page, with the same behavior and defaults as in `POST /web/scrape`.
     */
    #[Optional]
    public ?TimeoutOpts $timeoutOpts;

    /**
     * Zero data retention is not available for batches, because batches store their results. Sending `enabled` returns `ZDR_NOT_SUPPORTED`.
     *
     * @var value-of<Zdr>|null $zdr
     */
    #[Optional(enum: Zdr::class)]
    public ?string $zdr;

    /**
     * `new Data()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Data::with(formats: ..., urls: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Data)->withFormats(...)->withURLs(...)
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
     * @param Formats|FormatsShape $formats
     * @param list<URL|URLShape> $urls
     * @param ChangesParams|ChangesParamsShape|null $changesParams
     * @param HighlightsParams|HighlightsParamsShape|null $highlightsParams
     * @param ImageParams|ImageParamsShape|null $imageParams
     * @param JsonParams|JsonParamsShape|null $jsonParams
     * @param MarkdownParams|MarkdownParamsShape|null $markdownParams
     * @param NetworkParams|NetworkParamsShape|null $networkParams
     * @param ParseParamsShape|null $parseParams
     * @param ProductParams|ProductParamsShape|null $productParams
     * @param ScreenshotParams|ScreenshotParamsShape|null $screenshotParams
     * @param SharedParams|SharedParamsShape|null $sharedParams
     * @param list<string>|null $tags
     * @param TimeoutOpts|TimeoutOptsShape|null $timeoutOpts
     * @param Zdr|value-of<Zdr>|null $zdr
     */
    public static function with(
        Formats|array $formats,
        array $urls,
        ChangesParams|array|null $changesParams = null,
        HighlightsParams|array|null $highlightsParams = null,
        ImageParams|array|null $imageParams = null,
        JsonParams|array|null $jsonParams = null,
        MarkdownParams|array|null $markdownParams = null,
        ?int $maxAgeMs = null,
        NetworkParams|array|null $networkParams = null,
        UnionMember0|array|UnionMember1|null $parseParams = null,
        ProductParams|array|null $productParams = null,
        ScreenshotParams|array|null $screenshotParams = null,
        SharedParams|array|null $sharedParams = null,
        ?array $tags = null,
        TimeoutOpts|array|null $timeoutOpts = null,
        Zdr|string|null $zdr = null,
    ): self {
        $self = new self;

        $self['formats'] = $formats;
        $self['urls'] = $urls;

        null !== $changesParams && $self['changesParams'] = $changesParams;
        null !== $highlightsParams && $self['highlightsParams'] = $highlightsParams;
        null !== $imageParams && $self['imageParams'] = $imageParams;
        null !== $jsonParams && $self['jsonParams'] = $jsonParams;
        null !== $markdownParams && $self['markdownParams'] = $markdownParams;
        null !== $maxAgeMs && $self['maxAgeMs'] = $maxAgeMs;
        null !== $networkParams && $self['networkParams'] = $networkParams;
        null !== $parseParams && $self['parseParams'] = $parseParams;
        null !== $productParams && $self['productParams'] = $productParams;
        null !== $screenshotParams && $self['screenshotParams'] = $screenshotParams;
        null !== $sharedParams && $self['sharedParams'] = $sharedParams;
        null !== $tags && $self['tags'] = $tags;
        null !== $timeoutOpts && $self['timeoutOpts'] = $timeoutOpts;
        null !== $zdr && $self['zdr'] = $zdr;

        return $self;
    }

    /**
     * Outputs to return. Set at least one to `true`.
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
     * Pages to scrape, up to 100,000.
     *
     * @param list<URL|URLShape> $urls
     */
    public function withURLs(array $urls): self
    {
        $self = clone $this;
        $self['urls'] = $urls;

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
     * Time limit for each page, with the same behavior and defaults as in `POST /web/scrape`.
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
     * Zero data retention is not available for batches, because batches store their results. Sending `enabled` returns `ZDR_NOT_SUPPORTED`.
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
