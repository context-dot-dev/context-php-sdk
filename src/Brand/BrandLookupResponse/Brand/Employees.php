<?php

declare(strict_types=1);

namespace ContextDev\Brand\BrandLookupResponse\Brand;

use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * Employee headcount.
 *
 * @phpstan-type EmployeesShape = array{
 *   count: int|null, max: int|null, min: int|null
 * }
 */
final class Employees implements BaseModel
{
    /** @use SdkModel<EmployeesShape> */
    use SdkModel;

    /**
     * Exact employee count.
     */
    #[Required]
    public ?int $count;

    /**
     * Upper bound of the headcount range. `null` for open-ended ranges.
     */
    #[Required]
    public ?int $max;

    /**
     * Lower bound of the headcount range.
     */
    #[Required]
    public ?int $min;

    /**
     * `new Employees()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Employees::with(count: ..., max: ..., min: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Employees)->withCount(...)->withMax(...)->withMin(...)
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
    public static function with(?int $count, ?int $max, ?int $min): self
    {
        $self = new self;

        $self['count'] = $count;
        $self['max'] = $max;
        $self['min'] = $min;

        return $self;
    }

    /**
     * Exact employee count.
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
