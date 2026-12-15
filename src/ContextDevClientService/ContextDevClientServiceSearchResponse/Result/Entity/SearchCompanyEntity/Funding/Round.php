<?php

declare(strict_types=1);

namespace ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity\SearchCompanyEntity\Funding;

use ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity\SearchCompanyEntity\Funding\Round\Phase;
use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * @phpstan-type RoundShape = array{
 *   date: string,
 *   type: string,
 *   amountUsd?: int|null,
 *   phase?: null|Phase|value-of<Phase>,
 * }
 */
final class Round implements BaseModel
{
    /** @use SdkModel<RoundShape> */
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
     * Whether the round is the `initial` financing or an `extension`. `null` when unknown.
     *
     * @var value-of<Phase>|null $phase
     */
    #[Optional(enum: Phase::class, nullable: true)]
    public ?string $phase;

    /**
     * `new Round()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Round::with(date: ..., type: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Round)->withDate(...)->withType(...)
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
     * @param Phase|value-of<Phase>|null $phase
     */
    public static function with(
        string $date,
        string $type,
        ?int $amountUsd = null,
        Phase|string|null $phase = null,
    ): self {
        $self = new self;

        $self['date'] = $date;
        $self['type'] = $type;

        null !== $amountUsd && $self['amountUsd'] = $amountUsd;
        null !== $phase && $self['phase'] = $phase;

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

    /**
     * Whether the round is the `initial` financing or an `extension`. `null` when unknown.
     *
     * @param Phase|value-of<Phase>|null $phase
     */
    public function withPhase(Phase|string|null $phase): self
    {
        $self = clone $this;
        $self['phase'] = $phase;

        return $self;
    }
}
