<?php

declare(strict_types=1);

namespace ContextDev\Brand\BrandLookupResponse\Brand;

use ContextDev\Brand\BrandLookupResponse\Brand\Icon\Dark;
use ContextDev\Brand\BrandLookupResponse\Brand\Icon\Light;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * Best square icon for each background.
 *
 * @phpstan-import-type DarkShape from \ContextDev\Brand\BrandLookupResponse\Brand\Icon\Dark
 * @phpstan-import-type LightShape from \ContextDev\Brand\BrandLookupResponse\Brand\Icon\Light
 *
 * @phpstan-type IconShape = array{
 *   dark: null|Dark|DarkShape, light: null|Light|LightShape
 * }
 */
final class Icon implements BaseModel
{
    /** @use SdkModel<IconShape> */
    use SdkModel;

    /**
     * Image to place on a dark background.
     */
    #[Required]
    public ?Dark $dark;

    /**
     * Image to place on a light background.
     */
    #[Required]
    public ?Light $light;

    /**
     * `new Icon()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Icon::with(dark: ..., light: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Icon)->withDark(...)->withLight(...)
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
     * @param Dark|DarkShape|null $dark
     * @param Light|LightShape|null $light
     */
    public static function with(
        Dark|array|null $dark,
        Light|array|null $light
    ): self {
        $self = new self;

        $self['dark'] = $dark;
        $self['light'] = $light;

        return $self;
    }

    /**
     * Image to place on a dark background.
     *
     * @param Dark|DarkShape|null $dark
     */
    public function withDark(Dark|array|null $dark): self
    {
        $self = clone $this;
        $self['dark'] = $dark;

        return $self;
    }

    /**
     * Image to place on a light background.
     *
     * @param Light|LightShape|null $light
     */
    public function withLight(Light|array|null $light): self
    {
        $self = clone $this;
        $self['light'] = $light;

        return $self;
    }
}
