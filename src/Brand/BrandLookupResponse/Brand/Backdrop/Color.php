<?php

declare(strict_types=1);

namespace ContextDev\Brand\BrandLookupResponse\Brand\Backdrop;

use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * @phpstan-type ColorShape = array{hex: string, name: string|null}
 */
final class Color implements BaseModel
{
    /** @use SdkModel<ColorShape> */
    use SdkModel;

    /**
     * Hex color code, such as `#533afd`.
     */
    #[Required]
    public string $hex;

    /**
     * Human-readable color name.
     */
    #[Required]
    public ?string $name;

    /**
     * `new Color()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Color::with(hex: ..., name: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Color)->withHex(...)->withName(...)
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
    public static function with(string $hex, ?string $name): self
    {
        $self = new self;

        $self['hex'] = $hex;
        $self['name'] = $name;

        return $self;
    }

    /**
     * Hex color code, such as `#533afd`.
     */
    public function withHex(string $hex): self
    {
        $self = clone $this;
        $self['hex'] = $hex;

        return $self;
    }

    /**
     * Human-readable color name.
     */
    public function withName(?string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }
}
