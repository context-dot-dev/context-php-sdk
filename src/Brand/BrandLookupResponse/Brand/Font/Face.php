<?php

declare(strict_types=1);

namespace ContextDev\Brand\BrandLookupResponse\Brand\Font;

use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * @phpstan-type FaceShape = array{
 *   style: string,
 *   unicodeRange: string|null,
 *   url: string,
 *   weight: string,
 *   width: string|null,
 * }
 */
final class Face implements BaseModel
{
    /** @use SdkModel<FaceShape> */
    use SdkModel;

    /**
     * CSS `font-style`, such as `normal` or `italic`.
     */
    #[Required]
    public string $style;

    /**
     * CSS `unicode-range`, when the file covers only some characters.
     */
    #[Required('unicode_range')]
    public ?string $unicodeRange;

    /**
     * URL of the font file, or an inline data URL.
     */
    #[Required]
    public string $url;

    /**
     * CSS `font-weight`. A variable font has a range, such as `300 500`.
     */
    #[Required]
    public string $weight;

    /**
     * CSS `font-stretch`, when the font sets one.
     */
    #[Required]
    public ?string $width;

    /**
     * `new Face()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Face::with(style: ..., unicodeRange: ..., url: ..., weight: ..., width: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Face)
     *   ->withStyle(...)
     *   ->withUnicodeRange(...)
     *   ->withURL(...)
     *   ->withWeight(...)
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
     */
    public static function with(
        string $style,
        ?string $unicodeRange,
        string $url,
        string $weight,
        ?string $width,
    ): self {
        $self = new self;

        $self['style'] = $style;
        $self['unicodeRange'] = $unicodeRange;
        $self['url'] = $url;
        $self['weight'] = $weight;
        $self['width'] = $width;

        return $self;
    }

    /**
     * CSS `font-style`, such as `normal` or `italic`.
     */
    public function withStyle(string $style): self
    {
        $self = clone $this;
        $self['style'] = $style;

        return $self;
    }

    /**
     * CSS `unicode-range`, when the file covers only some characters.
     */
    public function withUnicodeRange(?string $unicodeRange): self
    {
        $self = clone $this;
        $self['unicodeRange'] = $unicodeRange;

        return $self;
    }

    /**
     * URL of the font file, or an inline data URL.
     */
    public function withURL(string $url): self
    {
        $self = clone $this;
        $self['url'] = $url;

        return $self;
    }

    /**
     * CSS `font-weight`. A variable font has a range, such as `300 500`.
     */
    public function withWeight(string $weight): self
    {
        $self = clone $this;
        $self['weight'] = $weight;

        return $self;
    }

    /**
     * CSS `font-stretch`, when the font sets one.
     */
    public function withWidth(?string $width): self
    {
        $self = clone $this;
        $self['width'] = $width;

        return $self;
    }
}
