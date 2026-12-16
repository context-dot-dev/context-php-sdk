<?php

declare(strict_types=1);

namespace ContextDev\Brand\BrandLookupResponse\Brand;

use ContextDev\Brand\BrandLookupResponse\Brand\Industry1\Industry;
use ContextDev\Brand\BrandLookupResponse\Brand\Industry1\Subindustry;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * @phpstan-type Industry1Shape = array{
 *   industry: Industry|value-of<Industry>,
 *   subindustry: Subindustry|value-of<Subindustry>,
 * }
 */
final class Industry1 implements BaseModel
{
    /** @use SdkModel<Industry1Shape> */
    use SdkModel;

    /**
     * Top-level industry in the Easy Industry Classification (EIC).
     *
     * @var value-of<Industry> $industry
     */
    #[Required(enum: Industry::class)]
    public string $industry;

    /**
     * Subindustry in the Easy Industry Classification (EIC).
     *
     * @var value-of<Subindustry> $subindustry
     */
    #[Required(enum: Subindustry::class)]
    public string $subindustry;

    /**
     * `new Industry1()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Industry1::with(industry: ..., subindustry: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Industry1)->withIndustry(...)->withSubindustry(...)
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
     * @param Industry|value-of<Industry> $industry
     * @param Subindustry|value-of<Subindustry> $subindustry
     */
    public static function with(
        Industry|string $industry,
        Subindustry|string $subindustry
    ): self {
        $self = new self;

        $self['industry'] = $industry;
        $self['subindustry'] = $subindustry;

        return $self;
    }

    /**
     * Top-level industry in the Easy Industry Classification (EIC).
     *
     * @param Industry|value-of<Industry> $industry
     */
    public function withIndustry(Industry|string $industry): self
    {
        $self = clone $this;
        $self['industry'] = $industry;

        return $self;
    }

    /**
     * Subindustry in the Easy Industry Classification (EIC).
     *
     * @param Subindustry|value-of<Subindustry> $subindustry
     */
    public function withSubindustry(Subindustry|string $subindustry): self
    {
        $self = clone $this;
        $self['subindustry'] = $subindustry;

        return $self;
    }
}
