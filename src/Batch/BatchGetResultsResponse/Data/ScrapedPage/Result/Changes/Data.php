<?php

declare(strict_types=1);

namespace ContextDev\Batch\BatchGetResultsResponse\Data\ScrapedPage\Result\Changes;

use ContextDev\Batch\BatchGetResultsResponse\Data\ScrapedPage\Result\Changes\Data\Checks;
use ContextDev\Batch\BatchGetResultsResponse\Data\ScrapedPage\Result\Changes\Data\Status;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * How the page compares with your last scrape of it.
 *
 * @phpstan-import-type ChecksShape from \ContextDev\Batch\BatchGetResultsResponse\Data\ScrapedPage\Result\Changes\Data\Checks
 *
 * @phpstan-type DataShape = array{
 *   checks: Checks|ChecksShape,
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
     * Each check on its own, whichever ones `changesParams.compareBy` used.
     */
    #[Required]
    public Checks $checks;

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
     * `new` when you have not scraped this page with these content options before, `changed` when any check in `changesParams.compareBy` changed since your last scrape, `unchanged` otherwise.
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
     * Data::with(
     *   checks: ..., contentHash: ..., diff: ..., previousScrapeAt: ..., status: ...
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Data)
     *   ->withChecks(...)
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
     * @param Checks|ChecksShape $checks
     * @param Status|value-of<Status> $status
     */
    public static function with(
        Checks|array $checks,
        string $contentHash,
        ?string $diff,
        ?\DateTimeInterface $previousScrapeAt,
        Status|string $status,
    ): self {
        $self = new self;

        $self['checks'] = $checks;
        $self['contentHash'] = $contentHash;
        $self['diff'] = $diff;
        $self['previousScrapeAt'] = $previousScrapeAt;
        $self['status'] = $status;

        return $self;
    }

    /**
     * Each check on its own, whichever ones `changesParams.compareBy` used.
     *
     * @param Checks|ChecksShape $checks
     */
    public function withChecks(Checks|array $checks): self
    {
        $self = clone $this;
        $self['checks'] = $checks;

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
     * `new` when you have not scraped this page with these content options before, `changed` when any check in `changesParams.compareBy` changed since your last scrape, `unchanged` otherwise.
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
