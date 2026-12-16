<?php

declare(strict_types=1);

namespace ContextDev\Brand\BrandLookupResponse\Brand\Styleguide\Typography;

use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * @phpstan-type H1Shape = array{
 *   fontFallbacks: list<string>,
 *   fontFamily: string,
 *   fontSize: string,
 *   fontWeight: float,
 *   letterSpacing: string,
 *   lineHeight: string,
 * }
 */
final class H1 implements BaseModel
{
    /** @use SdkModel<H1Shape> */
    use SdkModel;

    /**
     * Full font stack, in order.
     *
     * @var list<string> $fontFallbacks
     */
    #[Required('font_fallbacks', list: 'string')]
    public array $fontFallbacks;

    /**
     * First font in the stack.
     */
    #[Required('font_family')]
    public string $fontFamily;

    #[Required('font_size')]
    public string $fontSize;

    #[Required('font_weight')]
    public float $fontWeight;

    #[Required('letter_spacing')]
    public string $letterSpacing;

    #[Required('line_height')]
    public string $lineHeight;

    /**
     * `new H1()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * H1::with(
     *   fontFallbacks: ...,
     *   fontFamily: ...,
     *   fontSize: ...,
     *   fontWeight: ...,
     *   letterSpacing: ...,
     *   lineHeight: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new H1)
     *   ->withFontFallbacks(...)
     *   ->withFontFamily(...)
     *   ->withFontSize(...)
     *   ->withFontWeight(...)
     *   ->withLetterSpacing(...)
     *   ->withLineHeight(...)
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
     * @param list<string> $fontFallbacks
     */
    public static function with(
        array $fontFallbacks,
        string $fontFamily,
        string $fontSize,
        float $fontWeight,
        string $letterSpacing,
        string $lineHeight,
    ): self {
        $self = new self;

        $self['fontFallbacks'] = $fontFallbacks;
        $self['fontFamily'] = $fontFamily;
        $self['fontSize'] = $fontSize;
        $self['fontWeight'] = $fontWeight;
        $self['letterSpacing'] = $letterSpacing;
        $self['lineHeight'] = $lineHeight;

        return $self;
    }

    /**
     * Full font stack, in order.
     *
     * @param list<string> $fontFallbacks
     */
    public function withFontFallbacks(array $fontFallbacks): self
    {
        $self = clone $this;
        $self['fontFallbacks'] = $fontFallbacks;

        return $self;
    }

    /**
     * First font in the stack.
     */
    public function withFontFamily(string $fontFamily): self
    {
        $self = clone $this;
        $self['fontFamily'] = $fontFamily;

        return $self;
    }

    public function withFontSize(string $fontSize): self
    {
        $self = clone $this;
        $self['fontSize'] = $fontSize;

        return $self;
    }

    public function withFontWeight(float $fontWeight): self
    {
        $self = clone $this;
        $self['fontWeight'] = $fontWeight;

        return $self;
    }

    public function withLetterSpacing(string $letterSpacing): self
    {
        $self = clone $this;
        $self['letterSpacing'] = $letterSpacing;

        return $self;
    }

    public function withLineHeight(string $lineHeight): self
    {
        $self = clone $this;
        $self['lineHeight'] = $lineHeight;

        return $self;
    }
}
