<?php

declare(strict_types=1);

namespace ContextDev\Batch\BatchGetResultsResponse\Data\ScrapedPage\Result\Changes;

use ContextDev\Batch\BatchGetResultsResponse\Data\ScrapedPage\Result\Changes\Data\Status;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * How the page compares with your last scrape of it.
 *
 * @phpstan-type DataShape = array{
 *   contentHash: string,
 *   diff: string|null,
 *   previousScrapeAt: \DateTimeInterface|null,
 *   status: Status|value-of<Status>,
 * }
 */
final class Data implements BaseModel
{
    /** @use SdkModel<DataShape> */
    use SdkModel;

    /**
     * Fingerprint of the page content. Two scrapes with the same value returned the same content.
     */
    #[Required]
    public string $contentHash;

    /**
     * Lines added (`+`) and removed (`-`) since your last scrape. `null` unless `changesParams.diff` is set, `status` is `changed`, and the change is small enough to diff: at most 400 changed lines on a page of up to 200,000 characters.
     */
    #[Required]
    public ?string $diff;

    /**
     * When you last scraped this page. `null` when `status` is `new`.
     */
    #[Required]
    public ?\DateTimeInterface $previousScrapeAt;

    /**
     * `new` when you have not scraped this page with these content options before, `changed` when its content differs from your last scrape, `unchanged` when it is the same.
     *
     * @var value-of<Status> $status
     */
    #[Required(enum: Status::class)]
    public string $status;

    /**
     * `new Data()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Data::with(contentHash: ..., diff: ..., previousScrapeAt: ..., status: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Data)
     *   ->withContentHash(...)
     *   ->withDiff(...)
     *   ->withPreviousScrapeAt(...)
     *   ->withStatus(...)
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
     * @param Status|value-of<Status> $status
     */
    public static function with(
        string $contentHash,
        ?string $diff,
        ?\DateTimeInterface $previousScrapeAt,
        Status|string $status,
    ): self {
        $self = new self;

        $self['contentHash'] = $contentHash;
        $self['diff'] = $diff;
        $self['previousScrapeAt'] = $previousScrapeAt;
        $self['status'] = $status;

        return $self;
    }

    /**
     * Fingerprint of the page content. Two scrapes with the same value returned the same content.
     */
    public function withContentHash(string $contentHash): self
    {
        $self = clone $this;
        $self['contentHash'] = $contentHash;

        return $self;
    }

    /**
     * Lines added (`+`) and removed (`-`) since your last scrape. `null` unless `changesParams.diff` is set, `status` is `changed`, and the change is small enough to diff: at most 400 changed lines on a page of up to 200,000 characters.
     */
    public function withDiff(?string $diff): self
    {
        $self = clone $this;
        $self['diff'] = $diff;

        return $self;
    }

    /**
     * When you last scraped this page. `null` when `status` is `new`.
     */
    public function withPreviousScrapeAt(
        ?\DateTimeInterface $previousScrapeAt
    ): self {
        $self = clone $this;
        $self['previousScrapeAt'] = $previousScrapeAt;

        return $self;
    }

    /**
     * `new` when you have not scraped this page with these content options before, `changed` when its content differs from your last scrape, `unchanged` when it is the same.
     *
     * @param Status|value-of<Status> $status
     */
    public function withStatus(Status|string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }
}
