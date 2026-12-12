<?php

declare(strict_types=1);

namespace ContextDev\Batch\BatchSubmitParams\Input\Scrape\Data;

use ContextDev\Batch\BatchSubmitParams\Input\Scrape\Data\ChangesParams\CompareBy;
use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * Options for the `changes` output. Requires `formats.changes: true`.
 *
 * @phpstan-type ChangesParamsShape = array{
 *   compareBy?: list<CompareBy|value-of<CompareBy>>|null,
 *   diff?: bool|null,
 *   streamID?: string|null,
 * }
 */
final class ChangesParams implements BaseModel
{
    /** @use SdkModel<ChangesParamsShape> */
    use SdkModel;

    /**
     * Checks that decide `changes.data.status`: `content` compares the page content, `etag` compares its `ETag` header. The page is `changed` when any listed check changed. An `etag` check falls back to `content` when the page has no `ETag`.
     *
     * @var list<value-of<CompareBy>>|null $compareBy
     */
    #[Optional(list: CompareBy::class)]
    public ?array $compareBy;

    /**
     * Also return the lines added and removed since your last scrape, as `changes.data.diff`.
     */
    #[Optional]
    public ?bool $diff;

    /**
     * Keeps a separate change history for this URL. A scrape is compared only with your last scrape that used the same `streamId`.
     */
    #[Optional('streamId')]
    public ?string $streamID;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<CompareBy|value-of<CompareBy>>|null $compareBy
     */
    public static function with(
        ?array $compareBy = null,
        ?bool $diff = null,
        ?string $streamID = null
    ): self {
        $self = new self;

        null !== $compareBy && $self['compareBy'] = $compareBy;
        null !== $diff && $self['diff'] = $diff;
        null !== $streamID && $self['streamID'] = $streamID;

        return $self;
    }

    /**
     * Checks that decide `changes.data.status`: `content` compares the page content, `etag` compares its `ETag` header. The page is `changed` when any listed check changed. An `etag` check falls back to `content` when the page has no `ETag`.
     *
     * @param list<CompareBy|value-of<CompareBy>> $compareBy
     */
    public function withCompareBy(array $compareBy): self
    {
        $self = clone $this;
        $self['compareBy'] = $compareBy;

        return $self;
    }

    /**
     * Also return the lines added and removed since your last scrape, as `changes.data.diff`.
     */
    public function withDiff(bool $diff): self
    {
        $self = clone $this;
        $self['diff'] = $diff;

        return $self;
    }

    /**
     * Keeps a separate change history for this URL. A scrape is compared only with your last scrape that used the same `streamId`.
     */
    public function withStreamID(string $streamID): self
    {
        $self = clone $this;
        $self['streamID'] = $streamID;

        return $self;
    }
}
