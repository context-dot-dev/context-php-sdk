<?php

declare(strict_types=1);

namespace ContextDev\Brand\BrandLookupResponse\Brand;

use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * Icon browsers show in the tab of the brand's website. `null` when the website has none of its own.
 *
 * @phpstan-type FaviconShape = array{height: int, url: string, width: int}
 */
final class Favicon implements BaseModel
{
    /** @use SdkModel<FaviconShape> */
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
     * `new Favicon()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Favicon::with(height: ..., url: ..., width: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Favicon)->withHeight(...)->withURL(...)->withWidth(...)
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
