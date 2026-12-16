<?php

declare(strict_types=1);

namespace ContextDev\Brand;

use ContextDev\Brand\LogoAsset\Color;
use ContextDev\Brand\LogoAsset\Mode;
use ContextDev\Brand\LogoAsset\Type;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type ColorShape from \ContextDev\Brand\LogoAsset\Color
 *
 * @phpstan-type LogoAssetShape = array{
 *   colors: list<Color|ColorShape>,
 *   height: int,
 *   mode: Mode|value-of<Mode>,
 *   type: Type|value-of<Type>,
 *   url: string,
 *   width: int,
 * }
 */
final class LogoAsset implements BaseModel
{
    /** @use SdkModel<LogoAssetShape> */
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
     * Background the image suits. `has_opaque_background` suits both, because the image has its own.
     *
     * @var value-of<Mode> $mode
     */
    #[Required(enum: Mode::class)]
    public string $mode;

    /**
     * `logo` is the wide version, `icon` the square one.
     *
     * @var value-of<Type> $type
     */
    #[Required(enum: Type::class)]
    public string $type;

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
     * `new LogoAsset()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * LogoAsset::with(
     *   colors: ..., height: ..., mode: ..., type: ..., url: ..., width: ...
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new LogoAsset)
     *   ->withColors(...)
     *   ->withHeight(...)
     *   ->withMode(...)
     *   ->withType(...)
     *   ->withURL(...)
     *   ->withWidth(...)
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
     * @param Mode|value-of<Mode> $mode
     * @param Type|value-of<Type> $type
     */
    public static function with(
        array $colors,
        int $height,
        Mode|string $mode,
        Type|string $type,
        string $url,
        int $width,
    ): self {
        $self = new self;

        $self['colors'] = $colors;
        $self['height'] = $height;
        $self['mode'] = $mode;
        $self['type'] = $type;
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
     * Background the image suits. `has_opaque_background` suits both, because the image has its own.
     *
     * @param Mode|value-of<Mode> $mode
     */
    public function withMode(Mode|string $mode): self
    {
        $self = clone $this;
        $self['mode'] = $mode;

        return $self;
    }

    /**
     * `logo` is the wide version, `icon` the square one.
     *
     * @param Type|value-of<Type> $type
     */
    public function withType(Type|string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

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
