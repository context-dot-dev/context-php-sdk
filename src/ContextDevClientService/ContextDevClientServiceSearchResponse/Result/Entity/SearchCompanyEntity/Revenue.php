<?php

declare(strict_types=1);

namespace ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity\SearchCompanyEntity;

use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * Estimated annual revenue range, in US dollars.
 *
 * @phpstan-type RevenueShape = array{maxUsd?: int|null, minUsd?: int|null}
 */
final class Revenue implements BaseModel
{
    /** @use SdkModel<RevenueShape> */
    use SdkModel;

    /**
     * High end of the annual revenue estimate, in US dollars.
     */
    #[Optional('max_usd', nullable: true)]
    public ?int $maxUsd;

    /**
     * Low end of the annual revenue estimate, in US dollars.
     */
    #[Optional('min_usd', nullable: true)]
    public ?int $minUsd;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(?int $maxUsd = null, ?int $minUsd = null): self
    {
        $self = new self;

        null !== $maxUsd && $self['maxUsd'] = $maxUsd;
        null !== $minUsd && $self['minUsd'] = $minUsd;

        return $self;
    }

    /**
     * High end of the annual revenue estimate, in US dollars.
     */
    public function withMaxUsd(?int $maxUsd): self
    {
        $self = clone $this;
        $self['maxUsd'] = $maxUsd;

        return $self;
    }

    /**
     * Low end of the annual revenue estimate, in US dollars.
     */
    public function withMinUsd(?int $minUsd): self
    {
        $self = clone $this;
        $self['minUsd'] = $minUsd;

        return $self;
    }
}
