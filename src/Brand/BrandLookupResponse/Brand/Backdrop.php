<?php

declare(strict_types=1);

namespace ContextDev\Brand\BrandLookupResponse\Brand;

use ContextDev\Brand\BrandLookupResponse\Brand\Backdrop\Color;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type ColorShape from \ContextDev\Brand\BrandLookupResponse\Brand\Backdrop\Color
 *
 * @phpstan-type BackdropShape = array{
 *   colors: list<Color|ColorShape>, height: int, url: string, width: int
 * }
 */
final class Backdrop implements BaseModel
{
    /** @use SdkModel<BackdropShape> */
    use SdkModel;

    /**
     * Colors in the image.
     *
     * @var list<Color> $colors
     */
    #[Required(list: Color::class)]
    public array $colors;

    /**
     * Height, in pixels.
     */
    #[Required]
    public int $height;

    /**
     * URL of the hosted image.
     */
    #[Required]
    public string $url;

    /**
     * Width, in pixels.
     */
    #[Required]
    public int $width;

    /**
     * `new Backdrop()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Backdrop::with(colors: ..., height: ..., url: ..., width: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Backdrop)->withColors(...)->withHeight(...)->withURL(...)->withWidth(...)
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
     * @param list<Color|ColorShape> $colors
     */
    public static function with(
        array $colors,
        int $height,
        string $url,
        int $width
    ): self {
        $self = new self;

        $self['colors'] = $colors;
        $self['height'] = $height;
        $self['url'] = $url;
        $self['width'] = $width;

        return $self;
    }

    /**
     * Colors in the image.
     *
     * @param list<Color|ColorShape> $colors
     */
    public function withColors(array $colors): self
    {
        $self = clone $this;
        $self['colors'] = $colors;

        return $self;
    }

    /**
     * Height, in pixels.
     */
    public function withHeight(int $height): self
    {
        $self = clone $this;
        $self['height'] = $height;

        return $self;
    }

    /**
     * URL of the hosted image.
     */
    public function withURL(string $url): self
    {
        $self = clone $this;
        $self['url'] = $url;

        return $self;
    }

    /**
     * Width, in pixels.
     */
    public function withWidth(int $width): self
    {
        $self = clone $this;
        $self['width'] = $width;

        return $self;
    }
}
