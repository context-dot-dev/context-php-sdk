<?php

declare(strict_types=1);

namespace ContextDev\Brand\BrandLookupResponse\Brand\Styleguide;

use ContextDev\Brand\BrandLookupResponse\Brand\Styleguide\Typography\H1;
use ContextDev\Brand\BrandLookupResponse\Brand\Styleguide\Typography\H2;
use ContextDev\Brand\BrandLookupResponse\Brand\Styleguide\Typography\H3;
use ContextDev\Brand\BrandLookupResponse\Brand\Styleguide\Typography\H4;
use ContextDev\Brand\BrandLookupResponse\Brand\Styleguide\Typography\P;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * Heading and paragraph styles.
 *
 * @phpstan-import-type H1Shape from \ContextDev\Brand\BrandLookupResponse\Brand\Styleguide\Typography\H1
 * @phpstan-import-type H2Shape from \ContextDev\Brand\BrandLookupResponse\Brand\Styleguide\Typography\H2
 * @phpstan-import-type H3Shape from \ContextDev\Brand\BrandLookupResponse\Brand\Styleguide\Typography\H3
 * @phpstan-import-type H4Shape from \ContextDev\Brand\BrandLookupResponse\Brand\Styleguide\Typography\H4
 * @phpstan-import-type PShape from \ContextDev\Brand\BrandLookupResponse\Brand\Styleguide\Typography\P
 *
 * @phpstan-type TypographyShape = array{
 *   h1: null|H1|H1Shape,
 *   h2: null|H2|H2Shape,
 *   h3: null|H3|H3Shape,
 *   h4: null|H4|H4Shape,
 *   p: null|P|PShape,
 * }
 */
final class Typography implements BaseModel
{
    /** @use SdkModel<TypographyShape> */
    use SdkModel;

    #[Required]
    public ?H1 $h1;

    #[Required]
    public ?H2 $h2;

    #[Required]
    public ?H3 $h3;

    #[Required]
    public ?H4 $h4;

    #[Required]
    public ?P $p;

    /**
     * `new Typography()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Typography::with(h1: ..., h2: ..., h3: ..., h4: ..., p: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Typography)->withH1(...)->withH2(...)->withH3(...)->withH4(...)->withP(...)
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
     * @param H1|H1Shape|null $h1
     * @param H2|H2Shape|null $h2
     * @param H3|H3Shape|null $h3
     * @param H4|H4Shape|null $h4
     * @param P|PShape|null $p
     */
    public static function with(
        H1|array|null $h1,
        H2|array|null $h2,
        H3|array|null $h3,
        H4|array|null $h4,
        P|array|null $p,
    ): self {
        $self = new self;

        $self['h1'] = $h1;
        $self['h2'] = $h2;
        $self['h3'] = $h3;
        $self['h4'] = $h4;
        $self['p'] = $p;

        return $self;
    }

    /**
     * @param H1|H1Shape|null $h1
     */
    public function withH1(H1|array|null $h1): self
    {
        $self = clone $this;
        $self['h1'] = $h1;

        return $self;
    }

    /**
     * @param H2|H2Shape|null $h2
     */
    public function withH2(H2|array|null $h2): self
    {
        $self = clone $this;
        $self['h2'] = $h2;

        return $self;
    }

    /**
     * @param H3|H3Shape|null $h3
     */
    public function withH3(H3|array|null $h3): self
    {
        $self = clone $this;
        $self['h3'] = $h3;

        return $self;
    }

    /**
     * @param H4|H4Shape|null $h4
     */
    public function withH4(H4|array|null $h4): self
    {
        $self = clone $this;
        $self['h4'] = $h4;

        return $self;
    }

    /**
     * @param P|PShape|null $p
     */
    public function withP(P|array|null $p): self
    {
        $self = clone $this;
        $self['p'] = $p;

        return $self;
    }
}
