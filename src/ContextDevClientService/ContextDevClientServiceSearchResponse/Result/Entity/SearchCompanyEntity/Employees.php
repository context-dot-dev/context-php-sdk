<?php

declare(strict_types=1);

namespace ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity\SearchCompanyEntity;

use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * Employee headcount, as an exact count, a range, or both.
 *
 * @phpstan-type EmployeesShape = array{
 *   count?: int|null, max?: int|null, min?: int|null
 * }
 */
final class Employees implements BaseModel
{
    /** @use SdkModel<EmployeesShape> */
    use SdkModel;

    /**
     * Exact employee count. `null` when unknown.
     */
    #[Optional(nullable: true)]
    public ?int $count;

    /**
     * Upper bound of the headcount range. `null` for open-ended ranges.
     */
    #[Optional(nullable: true)]
    public ?int $max;

    /**
     * Lower bound of the headcount range.
     */
    #[Optional(nullable: true)]
    public ?int $min;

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
        ?int $count = null,
        ?int $max = null,
        ?int $min = null
    ): self {
        $self = new self;

        null !== $count && $self['count'] = $count;
        null !== $max && $self['max'] = $max;
        null !== $min && $self['min'] = $min;

        return $self;
    }

    /**
     * Exact employee count. `null` when unknown.
     */
    public function withCount(?int $count): self
    {
        $self = clone $this;
        $self['count'] = $count;

        return $self;
    }

    /**
     * Upper bound of the headcount range. `null` for open-ended ranges.
     */
    public function withMax(?int $max): self
    {
        $self = clone $this;
        $self['max'] = $max;

        return $self;
    }

    /**
     * Lower bound of the headcount range.
     */
    public function withMin(?int $min): self
    {
        $self = clone $this;
        $self['min'] = $min;

        return $self;
    }
}
