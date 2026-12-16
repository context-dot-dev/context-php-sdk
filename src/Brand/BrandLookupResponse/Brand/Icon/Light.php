<?php

declare(strict_types=1);

namespace ContextDev\Brand\BrandLookupResponse\Brand\Icon;

use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * Image to place on a light background.
 *
 * @phpstan-type LightShape = array{height: int, url: string, width: int}
 */
final class Light implements BaseModel
{
    /** @use SdkModel<LightShape> */
    use SdkModel;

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
     * `new Light()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Light::with(height: ..., url: ..., width: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Light)->withHeight(...)->withURL(...)->withWidth(...)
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
    public static function with(int $height, string $url, int $width): self
    {
        $self = new self;

        $self['height'] = $height;
        $self['url'] = $url;
        $self['width'] = $width;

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
