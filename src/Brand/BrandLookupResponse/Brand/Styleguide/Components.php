<?php

declare(strict_types=1);

namespace ContextDev\Brand\BrandLookupResponse\Brand\Styleguide;

use ContextDev\Brand\BrandLookupResponse\Brand\Styleguide\Components\Button;
use ContextDev\Brand\BrandLookupResponse\Brand\Styleguide\Components\Card;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * Component styles.
 *
 * @phpstan-import-type ButtonShape from \ContextDev\Brand\BrandLookupResponse\Brand\Styleguide\Components\Button
 * @phpstan-import-type CardShape from \ContextDev\Brand\BrandLookupResponse\Brand\Styleguide\Components\Card
 *
 * @phpstan-type ComponentsShape = array{
 *   button: Button|ButtonShape, card: null|Card|CardShape
 * }
 */
final class Components implements BaseModel
{
    /** @use SdkModel<ComponentsShape> */
    use SdkModel;

    /**
     * Button and text link styles.
     */
    #[Required]
    public Button $button;

    /**
     * Card style.
     */
    #[Required]
    public ?Card $card;

    /**
     * `new Components()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Components::with(button: ..., card: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Components)->withButton(...)->withCard(...)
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
     * @param Button|ButtonShape $button
     * @param Card|CardShape|null $card
     */
    public static function with(
        Button|array $button,
        Card|array|null $card
    ): self {
        $self = new self;

        $self['button'] = $button;
        $self['card'] = $card;

        return $self;
    }

    /**
     * Button and text link styles.
     *
     * @param Button|ButtonShape $button
     */
    public function withButton(Button|array $button): self
    {
        $self = clone $this;
        $self['button'] = $button;

        return $self;
    }

    /**
     * Card style.
     *
     * @param Card|CardShape|null $card
     */
    public function withCard(Card|array|null $card): self
    {
        $self = clone $this;
        $self['card'] = $card;

        return $self;
    }
}
