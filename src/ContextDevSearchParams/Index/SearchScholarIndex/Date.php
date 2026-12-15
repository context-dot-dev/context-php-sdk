<?php

declare(strict_types=1);

namespace ContextDev\ContextDevSearchParams\Index\SearchScholarIndex;

use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * Publication date range. Undated papers are left out.
 *
 * @phpstan-import-type FromVariants from \ContextDev\ContextDevSearchParams\Index\SearchScholarIndex\Date\From
 * @phpstan-import-type ToVariants from \ContextDev\ContextDevSearchParams\Index\SearchScholarIndex\Date\To
 * @phpstan-import-type FromShape from \ContextDev\ContextDevSearchParams\Index\SearchScholarIndex\Date\From
 * @phpstan-import-type ToShape from \ContextDev\ContextDevSearchParams\Index\SearchScholarIndex\Date\To
 *
 * @phpstan-type DateShape = array{from?: FromShape|null, to?: ToShape|null}
 */
final class Date implements BaseModel
{
    /** @use SdkModel<DateShape> */
    use SdkModel;

    /**
     * Earliest publish date, inclusive, as an ISO 8601 date or date-time such as `2026-11-01`.
     *
     * @var FromVariants|null $from
     */
    #[Optional]
    public string|\DateTimeInterface|null $from;

    /**
     * Latest publish date, inclusive, as an ISO 8601 date or date-time. A date alone includes that whole day (UTC).
     *
     * @var ToVariants|null $to
     */
    #[Optional]
    public string|\DateTimeInterface|null $to;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param FromShape|null $from
     * @param ToShape|null $to
     */
    public static function with(
        string|\DateTimeInterface|null $from = null,
        string|\DateTimeInterface|null $to = null
    ): self {
        $self = new self;

        null !== $from && $self['from'] = $from;
        null !== $to && $self['to'] = $to;

        return $self;
    }

    /**
     * Earliest publish date, inclusive, as an ISO 8601 date or date-time such as `2026-11-01`.
     *
     * @param FromShape $from
     */
    public function withFrom(string|\DateTimeInterface $from): self
    {
        $self = clone $this;
        $self['from'] = $from;

        return $self;
    }

    /**
     * Latest publish date, inclusive, as an ISO 8601 date or date-time. A date alone includes that whole day (UTC).
     *
     * @param ToShape $to
     */
    public function withTo(string|\DateTimeInterface $to): self
    {
        $self = clone $this;
        $self['to'] = $to;

        return $self;
    }
}
