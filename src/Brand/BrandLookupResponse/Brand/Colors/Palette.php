<?php

declare(strict_types=1);

namespace ContextDev\Brand\BrandLookupResponse\Brand\Colors;

use ContextDev\Brand\BrandLookupResponse\Brand\Colors\Palette\Source;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * @phpstan-type PaletteShape = array{
 *   hex: string, name: string|null, source: null|Source|value-of<Source>
 * }
 */
final class Palette implements BaseModel
{
    /** @use SdkModel<PaletteShape> */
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
     * Whether the color comes from the website or from a logo.
     *
     * @var value-of<Source>|null $source
     */
    #[Required(enum: Source::class)]
    public ?string $source;

    /**
     * `new Palette()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Palette::with(hex: ..., name: ..., source: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Palette)->withHex(...)->withName(...)->withSource(...)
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
     * @param Source|value-of<Source>|null $source
     */
    public static function with(
        string $hex,
        ?string $name,
        Source|string|null $source
    ): self {
        $self = new self;

        $self['hex'] = $hex;
        $self['name'] = $name;
        $self['source'] = $source;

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

    /**
     * Whether the color comes from the website or from a logo.
     *
     * @param Source|value-of<Source>|null $source
     */
    public function withSource(Source|string|null $source): self
    {
        $self = clone $this;
        $self['source'] = $source;

        return $self;
    }
}
