<?php

declare(strict_types=1);

namespace ContextDev\Brand\BrandLookupResponse\Brand\Styleguide\Components\Button;

use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * @phpstan-type SecondaryShape = array{
 *   backgroundColor: string,
 *   borderColor: string,
 *   borderRadius: string,
 *   borderStyle: string,
 *   borderWidth: string,
 *   boxShadow: string,
 *   color: string,
 *   css: string,
 *   fontFallbacks: list<string>,
 *   fontFamily: string,
 *   fontSize: string,
 *   fontWeight: float,
 *   minHeight: string,
 *   minWidth: string,
 *   padding: string,
 *   textDecoration: string,
 *   textDecorationColor: string|null,
 * }
 */
final class Secondary implements BaseModel
{
    /** @use SdkModel<SecondaryShape> */
    use SdkModel;

    #[Required('background_color')]
    public string $backgroundColor;

    #[Required('border_color')]
    public string $borderColor;

    #[Required('border_radius')]
    public string $borderRadius;

    #[Required('border_style')]
    public string $borderStyle;

    #[Required('border_width')]
    public string $borderWidth;

    #[Required('box_shadow')]
    public string $boxShadow;

    /**
     * Text color.
     */
    #[Required]
    public string $color;

    /**
     * Ready-to-use CSS declarations for this style.
     */
    #[Required]
    public string $css;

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

    #[Required('min_height')]
    public string $minHeight;

    #[Required('min_width')]
    public string $minWidth;

    #[Required]
    public string $padding;

    #[Required('text_decoration')]
    public string $textDecoration;

    /**
     * Underline color, when it differs from the text color.
     */
    #[Required('text_decoration_color')]
    public ?string $textDecorationColor;

    /**
     * `new Secondary()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Secondary::with(
     *   backgroundColor: ...,
     *   borderColor: ...,
     *   borderRadius: ...,
     *   borderStyle: ...,
     *   borderWidth: ...,
     *   boxShadow: ...,
     *   color: ...,
     *   css: ...,
     *   fontFallbacks: ...,
     *   fontFamily: ...,
     *   fontSize: ...,
     *   fontWeight: ...,
     *   minHeight: ...,
     *   minWidth: ...,
     *   padding: ...,
     *   textDecoration: ...,
     *   textDecorationColor: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Secondary)
     *   ->withBackgroundColor(...)
     *   ->withBorderColor(...)
     *   ->withBorderRadius(...)
     *   ->withBorderStyle(...)
     *   ->withBorderWidth(...)
     *   ->withBoxShadow(...)
     *   ->withColor(...)
     *   ->withCss(...)
     *   ->withFontFallbacks(...)
     *   ->withFontFamily(...)
     *   ->withFontSize(...)
     *   ->withFontWeight(...)
     *   ->withMinHeight(...)
     *   ->withMinWidth(...)
     *   ->withPadding(...)
     *   ->withTextDecoration(...)
     *   ->withTextDecorationColor(...)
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
        string $backgroundColor,
        string $borderColor,
        string $borderRadius,
        string $borderStyle,
        string $borderWidth,
        string $boxShadow,
        string $color,
        string $css,
        array $fontFallbacks,
        string $fontFamily,
        string $fontSize,
        float $fontWeight,
        string $minHeight,
        string $minWidth,
        string $padding,
        string $textDecoration,
        ?string $textDecorationColor,
    ): self {
        $self = new self;

        $self['backgroundColor'] = $backgroundColor;
        $self['borderColor'] = $borderColor;
        $self['borderRadius'] = $borderRadius;
        $self['borderStyle'] = $borderStyle;
        $self['borderWidth'] = $borderWidth;
        $self['boxShadow'] = $boxShadow;
        $self['color'] = $color;
        $self['css'] = $css;
        $self['fontFallbacks'] = $fontFallbacks;
        $self['fontFamily'] = $fontFamily;
        $self['fontSize'] = $fontSize;
        $self['fontWeight'] = $fontWeight;
        $self['minHeight'] = $minHeight;
        $self['minWidth'] = $minWidth;
        $self['padding'] = $padding;
        $self['textDecoration'] = $textDecoration;
        $self['textDecorationColor'] = $textDecorationColor;

        return $self;
    }

    public function withBackgroundColor(string $backgroundColor): self
    {
        $self = clone $this;
        $self['backgroundColor'] = $backgroundColor;

        return $self;
    }

    public function withBorderColor(string $borderColor): self
    {
        $self = clone $this;
        $self['borderColor'] = $borderColor;

        return $self;
    }

    public function withBorderRadius(string $borderRadius): self
    {
        $self = clone $this;
        $self['borderRadius'] = $borderRadius;

        return $self;
    }

    public function withBorderStyle(string $borderStyle): self
    {
        $self = clone $this;
        $self['borderStyle'] = $borderStyle;

        return $self;
    }

    public function withBorderWidth(string $borderWidth): self
    {
        $self = clone $this;
        $self['borderWidth'] = $borderWidth;

        return $self;
    }

    public function withBoxShadow(string $boxShadow): self
    {
        $self = clone $this;
        $self['boxShadow'] = $boxShadow;

        return $self;
    }

    /**
     * Text color.
     */
    public function withColor(string $color): self
    {
        $self = clone $this;
        $self['color'] = $color;

        return $self;
    }

    /**
     * Ready-to-use CSS declarations for this style.
     */
    public function withCss(string $css): self
    {
        $self = clone $this;
        $self['css'] = $css;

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

    public function withMinHeight(string $minHeight): self
    {
        $self = clone $this;
        $self['minHeight'] = $minHeight;

        return $self;
    }

    public function withMinWidth(string $minWidth): self
    {
        $self = clone $this;
        $self['minWidth'] = $minWidth;

        return $self;
    }

    public function withPadding(string $padding): self
    {
        $self = clone $this;
        $self['padding'] = $padding;

        return $self;
    }

    public function withTextDecoration(string $textDecoration): self
    {
        $self = clone $this;
        $self['textDecoration'] = $textDecoration;

        return $self;
    }

    /**
     * Underline color, when it differs from the text color.
     */
    public function withTextDecorationColor(?string $textDecorationColor): self
    {
        $self = clone $this;
        $self['textDecorationColor'] = $textDecorationColor;

        return $self;
    }
}
