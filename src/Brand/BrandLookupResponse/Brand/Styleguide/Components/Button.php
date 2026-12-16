<?php

declare(strict_types=1);

namespace ContextDev\Brand\BrandLookupResponse\Brand\Styleguide\Components;

use ContextDev\Brand\BrandLookupResponse\Brand\Styleguide\Components\Button\Link;
use ContextDev\Brand\BrandLookupResponse\Brand\Styleguide\Components\Button\Primary;
use ContextDev\Brand\BrandLookupResponse\Brand\Styleguide\Components\Button\Secondary;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * Button and text link styles.
 *
 * @phpstan-import-type LinkShape from \ContextDev\Brand\BrandLookupResponse\Brand\Styleguide\Components\Button\Link
 * @phpstan-import-type PrimaryShape from \ContextDev\Brand\BrandLookupResponse\Brand\Styleguide\Components\Button\Primary
 * @phpstan-import-type SecondaryShape from \ContextDev\Brand\BrandLookupResponse\Brand\Styleguide\Components\Button\Secondary
 *
 * @phpstan-type ButtonShape = array{
 *   link: null|Link|LinkShape,
 *   primary: null|Primary|PrimaryShape,
 *   secondary: null|Secondary|SecondaryShape,
 * }
 */
final class Button implements BaseModel
{
    /** @use SdkModel<ButtonShape> */
    use SdkModel;

    #[Required]
    public ?Link $link;

    #[Required]
    public ?Primary $primary;

    #[Required]
    public ?Secondary $secondary;

    /**
     * `new Button()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Button::with(link: ..., primary: ..., secondary: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Button)->withLink(...)->withPrimary(...)->withSecondary(...)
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
     * @param Link|LinkShape|null $link
     * @param Primary|PrimaryShape|null $primary
     * @param Secondary|SecondaryShape|null $secondary
     */
    public static function with(
        Link|array|null $link,
        Primary|array|null $primary,
        Secondary|array|null $secondary,
    ): self {
        $self = new self;

        $self['link'] = $link;
        $self['primary'] = $primary;
        $self['secondary'] = $secondary;

        return $self;
    }

    /**
     * @param Link|LinkShape|null $link
     */
    public function withLink(Link|array|null $link): self
    {
        $self = clone $this;
        $self['link'] = $link;

        return $self;
    }

    /**
     * @param Primary|PrimaryShape|null $primary
     */
    public function withPrimary(Primary|array|null $primary): self
    {
        $self = clone $this;
        $self['primary'] = $primary;

        return $self;
    }

    /**
     * @param Secondary|SecondaryShape|null $secondary
     */
    public function withSecondary(Secondary|array|null $secondary): self
    {
        $self = clone $this;
        $self['secondary'] = $secondary;

        return $self;
    }
}
