<?php

declare(strict_types=1);

namespace ContextDev\Brand\BrandLookupResponse\Brand;

use ContextDev\Brand\BrandLookupResponse\Brand\Colors\Palette;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * Brand colors.
 *
 * @phpstan-import-type PaletteShape from \ContextDev\Brand\BrandLookupResponse\Brand\Colors\Palette
 *
 * @phpstan-type ColorsShape = array{
 *   background: string|null,
 *   palette: list<Palette|PaletteShape>,
 *   primary: string|null,
 *   text: string|null,
 * }
 */
final class Colors implements BaseModel
{
    /** @use SdkModel<ColorsShape> */
    use SdkModel;

    /**
     * Background color of the brand's website, in hex.
     */
    #[Required]
    public ?string $background;

    /**
     * Every brand color found.
     *
     * @var list<Palette> $palette
     */
    #[Required(list: Palette::class)]
    public array $palette;

    /**
     * Main brand color, in hex.
     */
    #[Required]
    public ?string $primary;

    /**
     * Text color of the brand's website, in hex.
     */
    #[Required]
    public ?string $text;

    /**
     * `new Colors()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Colors::with(background: ..., palette: ..., primary: ..., text: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Colors)
     *   ->withBackground(...)
     *   ->withPalette(...)
     *   ->withPrimary(...)
     *   ->withText(...)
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
     * @param list<Palette|PaletteShape> $palette
     */
    public static function with(
        ?string $background,
        array $palette,
        ?string $primary,
        ?string $text
    ): self {
        $self = new self;

        $self['background'] = $background;
        $self['palette'] = $palette;
        $self['primary'] = $primary;
        $self['text'] = $text;

        return $self;
    }

    /**
     * Background color of the brand's website, in hex.
     */
    public function withBackground(?string $background): self
    {
        $self = clone $this;
        $self['background'] = $background;

        return $self;
    }

    /**
     * Every brand color found.
     *
     * @param list<Palette|PaletteShape> $palette
     */
    public function withPalette(array $palette): self
    {
        $self = clone $this;
        $self['palette'] = $palette;

        return $self;
    }

    /**
     * Main brand color, in hex.
     */
    public function withPrimary(?string $primary): self
    {
        $self = clone $this;
        $self['primary'] = $primary;

        return $self;
    }

    /**
     * Text color of the brand's website, in hex.
     */
    public function withText(?string $text): self
    {
        $self = clone $this;
        $self['text'] = $text;

        return $self;
    }
}
