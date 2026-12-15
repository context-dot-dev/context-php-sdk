<?php

declare(strict_types=1);

namespace ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity\SearchCompanyEntity;

use ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity\SearchCompanyEntity\Funding\LatestRound;
use ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity\SearchCompanyEntity\Funding\Round;
use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * Funding history.
 *
 * @phpstan-import-type RoundShape from \ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity\SearchCompanyEntity\Funding\Round
 * @phpstan-import-type LatestRoundShape from \ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity\SearchCompanyEntity\Funding\LatestRound
 *
 * @phpstan-type FundingShape = array{
 *   roundCount: int,
 *   rounds: list<Round|RoundShape>,
 *   latestRound?: null|LatestRound|LatestRoundShape,
 *   stage?: string|null,
 *   totalUsd?: int|null,
 * }
 */
final class Funding implements BaseModel
{
    /** @use SdkModel<FundingShape> */
    use SdkModel;

    /**
     * Count including rounds of unknown type. Can exceed the length of `rounds`.
     */
    #[Required('round_count')]
    public int $roundCount;

    /**
     * Rounds of known type. Only a uniquely matched latest round can include an amount.
     *
     * @var list<Round> $rounds
     */
    #[Required(list: Round::class)]
    public array $rounds;

    /**
     * Most recent round with a known type. `null` when no such round is known.
     */
    #[Optional('latest_round', nullable: true)]
    public ?LatestRound $latestRound;

    /**
     * Current funding stage, such as `series_b`. `null` when unknown.
     */
    #[Optional(nullable: true)]
    public ?string $stage;

    /**
     * Total disclosed funding in US dollars, including amounts missing from `rounds`.
     */
    #[Optional('total_usd', nullable: true)]
    public ?int $totalUsd;

    /**
     * `new Funding()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Funding::with(roundCount: ..., rounds: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Funding)->withRoundCount(...)->withRounds(...)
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
     * @param list<Round|RoundShape> $rounds
     * @param LatestRound|LatestRoundShape|null $latestRound
     */
    public static function with(
        int $roundCount,
        array $rounds,
        LatestRound|array|null $latestRound = null,
        ?string $stage = null,
        ?int $totalUsd = null,
    ): self {
        $self = new self;

        $self['roundCount'] = $roundCount;
        $self['rounds'] = $rounds;

        null !== $latestRound && $self['latestRound'] = $latestRound;
        null !== $stage && $self['stage'] = $stage;
        null !== $totalUsd && $self['totalUsd'] = $totalUsd;

        return $self;
    }

    /**
     * Count including rounds of unknown type. Can exceed the length of `rounds`.
     */
    public function withRoundCount(int $roundCount): self
    {
        $self = clone $this;
        $self['roundCount'] = $roundCount;

        return $self;
    }

    /**
     * Rounds of known type. Only a uniquely matched latest round can include an amount.
     *
     * @param list<Round|RoundShape> $rounds
     */
    public function withRounds(array $rounds): self
    {
        $self = clone $this;
        $self['rounds'] = $rounds;

        return $self;
    }

    /**
     * Most recent round with a known type. `null` when no such round is known.
     *
     * @param LatestRound|LatestRoundShape|null $latestRound
     */
    public function withLatestRound(LatestRound|array|null $latestRound): self
    {
        $self = clone $this;
        $self['latestRound'] = $latestRound;

        return $self;
    }

    /**
     * Current funding stage, such as `series_b`. `null` when unknown.
     */
    public function withStage(?string $stage): self
    {
        $self = clone $this;
        $self['stage'] = $stage;

        return $self;
    }

    /**
     * Total disclosed funding in US dollars, including amounts missing from `rounds`.
     */
    public function withTotalUsd(?int $totalUsd): self
    {
        $self = clone $this;
        $self['totalUsd'] = $totalUsd;

        return $self;
    }
}
