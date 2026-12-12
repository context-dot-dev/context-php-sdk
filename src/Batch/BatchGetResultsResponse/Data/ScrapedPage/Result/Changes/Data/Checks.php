<?php

declare(strict_types=1);

namespace ContextDev\Batch\BatchGetResultsResponse\Data\ScrapedPage\Result\Changes\Data;

use ContextDev\Batch\BatchGetResultsResponse\Data\ScrapedPage\Result\Changes\Data\Checks\Content;
use ContextDev\Batch\BatchGetResultsResponse\Data\ScrapedPage\Result\Changes\Data\Checks\Etag;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * Each check on its own, whichever ones `changesParams.compareBy` used.
 *
 * @phpstan-type ChecksShape = array{
 *   content: null|Content|value-of<Content>, etag: null|Etag|value-of<Etag>
 * }
 */
final class Checks implements BaseModel
{
    /** @use SdkModel<ChecksShape> */
    use SdkModel;

    /**
     * Whether the page content changed since your last scrape. `null` when `status` is `new`.
     *
     * @var value-of<Content>|null $content
     */
    #[Required(enum: Content::class)]
    public ?string $content;

    /**
     * Whether the page's `ETag` header changed since your last scrape. `null` when this scrape or the last one had no `ETag`.
     *
     * @var value-of<Etag>|null $etag
     */
    #[Required(enum: Etag::class)]
    public ?string $etag;

    /**
     * `new Checks()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Checks::with(content: ..., etag: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Checks)->withContent(...)->withEtag(...)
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
     * @param Content|value-of<Content>|null $content
     * @param Etag|value-of<Etag>|null $etag
     */
    public static function with(
        Content|string|null $content,
        Etag|string|null $etag
    ): self {
        $self = new self;

        $self['content'] = $content;
        $self['etag'] = $etag;

        return $self;
    }

    /**
     * Whether the page content changed since your last scrape. `null` when `status` is `new`.
     *
     * @param Content|value-of<Content>|null $content
     */
    public function withContent(Content|string|null $content): self
    {
        $self = clone $this;
        $self['content'] = $content;

        return $self;
    }

    /**
     * Whether the page's `ETag` header changed since your last scrape. `null` when this scrape or the last one had no `ETag`.
     *
     * @param Etag|value-of<Etag>|null $etag
     */
    public function withEtag(Etag|string|null $etag): self
    {
        $self = clone $this;
        $self['etag'] = $etag;

        return $self;
    }
}
