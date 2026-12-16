<?php

declare(strict_types=1);

namespace ContextDev\Brand\BrandLookupResponse\Brand;

use ContextDev\Brand\BrandLookupResponse\Brand\Styleguide\Components;
use ContextDev\Brand\BrandLookupResponse\Brand\Styleguide\Mode;
use ContextDev\Brand\BrandLookupResponse\Brand\Styleguide\Shadows;
use ContextDev\Brand\BrandLookupResponse\Brand\Styleguide\Spacing;
use ContextDev\Brand\BrandLookupResponse\Brand\Styleguide\Typography;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * Styles measured on the website. A style the website does not use is `null`, and so is the whole styleguide when the website could not be read.
 *
 * @phpstan-import-type ComponentsShape from \ContextDev\Brand\BrandLookupResponse\Brand\Styleguide\Components
 * @phpstan-import-type ShadowsShape from \ContextDev\Brand\BrandLookupResponse\Brand\Styleguide\Shadows
 * @phpstan-import-type SpacingShape from \ContextDev\Brand\BrandLookupResponse\Brand\Styleguide\Spacing
 * @phpstan-import-type TypographyShape from \ContextDev\Brand\BrandLookupResponse\Brand\Styleguide\Typography
 *
 * @phpstan-type StyleguideShape = array{
 *   components: Components|ComponentsShape,
 *   mode: Mode|value-of<Mode>,
 *   shadows: Shadows|ShadowsShape,
 *   spacing: null|Spacing|SpacingShape,
 *   typography: Typography|TypographyShape,
 * }
 */
final class Styleguide implements BaseModel
{
    /** @use SdkModel<StyleguideShape> */
    use SdkModel;

    /**
     * Component styles.
     */
    #[Required]
    public Components $components;

    /**
     * Whether the website is mainly light or dark.
     *
     * @var value-of<Mode> $mode
     */
    #[Required(enum: Mode::class)]
    public string $mode;

    /**
     * Box shadow scale, plus the inset shadow.
     */
    #[Required]
    public Shadows $shadows;

    /**
     * Spacing scale.
     */
    #[Required]
    public ?Spacing $spacing;

    /**
     * Heading and paragraph styles.
     */
    #[Required]
    public Typography $typography;

    /**
     * `new Styleguide()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Styleguide::with(
     *   components: ..., mode: ..., shadows: ..., spacing: ..., typography: ...
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Styleguide)
     *   ->withComponents(...)
     *   ->withMode(...)
     *   ->withShadows(...)
     *   ->withSpacing(...)
     *   ->withTypography(...)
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
     * @param Components|ComponentsShape $components
     * @param Mode|value-of<Mode> $mode
     * @param Shadows|ShadowsShape $shadows
     * @param Spacing|SpacingShape|null $spacing
     * @param Typography|TypographyShape $typography
     */
    public static function with(
        Components|array $components,
        Mode|string $mode,
        Shadows|array $shadows,
        Spacing|array|null $spacing,
        Typography|array $typography,
    ): self {
        $self = new self;

        $self['components'] = $components;
        $self['mode'] = $mode;
        $self['shadows'] = $shadows;
        $self['spacing'] = $spacing;
        $self['typography'] = $typography;

        return $self;
    }

    /**
     * Component styles.
     *
     * @param Components|ComponentsShape $components
     */
    public function withComponents(Components|array $components): self
    {
        $self = clone $this;
        $self['components'] = $components;

        return $self;
    }

    /**
     * Whether the website is mainly light or dark.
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
     * Box shadow scale, plus the inset shadow.
     *
     * @param Shadows|ShadowsShape $shadows
     */
    public function withShadows(Shadows|array $shadows): self
    {
        $self = clone $this;
        $self['shadows'] = $shadows;

        return $self;
    }

    /**
     * Spacing scale.
     *
     * @param Spacing|SpacingShape|null $spacing
     */
    public function withSpacing(Spacing|array|null $spacing): self
    {
        $self = clone $this;
        $self['spacing'] = $spacing;

        return $self;
    }

    /**
     * Heading and paragraph styles.
     *
     * @param Typography|TypographyShape $typography
     */
    public function withTypography(Typography|array $typography): self
    {
        $self = clone $this;
        $self['typography'] = $typography;

        return $self;
    }
}
