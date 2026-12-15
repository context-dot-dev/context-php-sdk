<?php

declare(strict_types=1);

namespace ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity\SearchCompanyEntity\Funding;

use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * Most recent round with a known type. `null` when no such round is known.
 *
 * @phpstan-type LatestRoundShape = array{
 *   date: string, type: string, amountUsd?: int|null
 * }
 */
final class LatestRound implements BaseModel
{
    /** @use SdkModel<LatestRoundShape> */
    use SdkModel;

    /**
     * Announcement date, as `YYYY-MM-DD`.
     */
    #[Required]
    public string $date;

    /**
     * Round type, such as `seed` or `series_b`.
     */
    #[Required]
    public string $type;

    /**
     * Round size in US dollars. `null` when unavailable in search, even if disclosed.
     */
    #[Optional('amount_usd', nullable: true)]
    public ?int $amountUsd;

    /**
     * `new LatestRound()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * LatestRound::with(date: ..., type: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new LatestRound)->withDate(...)->withType(...)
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
     */
    public static function with(
        string $date,
        string $type,
        ?int $amountUsd = null
    ): self {
        $self = new self;

        $self['date'] = $date;
        $self['type'] = $type;

        null !== $amountUsd && $self['amountUsd'] = $amountUsd;

        return $self;
    }

    /**
     * Announcement date, as `YYYY-MM-DD`.
     */
    public function withDate(string $date): self
    {
        $self = clone $this;
        $self['date'] = $date;

        return $self;
    }

    /**
     * Round type, such as `seed` or `series_b`.
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * Round size in US dollars. `null` when unavailable in search, even if disclosed.
     */
    public function withAmountUsd(?int $amountUsd): self
    {
        $self = clone $this;
        $self['amountUsd'] = $amountUsd;

        return $self;
    }
}
