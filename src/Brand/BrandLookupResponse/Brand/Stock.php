<?php

declare(strict_types=1);

namespace ContextDev\Brand\BrandLookupResponse\Brand;

use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * Stock listing. `null` when the company is not publicly traded.
 *
 * @phpstan-type StockShape = array{exchange: string, ticker: string}
 */
final class Stock implements BaseModel
{
    /** @use SdkModel<StockShape> */
    use SdkModel;

    /**
     * Exchange the stock trades on.
     */
    #[Required]
    public string $exchange;

    /**
     * Stock ticker symbol.
     */
    #[Required]
    public string $ticker;

    /**
     * `new Stock()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Stock::with(exchange: ..., ticker: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Stock)->withExchange(...)->withTicker(...)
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
    public static function with(string $exchange, string $ticker): self
    {
        $self = new self;

        $self['exchange'] = $exchange;
        $self['ticker'] = $ticker;

        return $self;
    }

    /**
     * Exchange the stock trades on.
     */
    public function withExchange(string $exchange): self
    {
        $self = clone $this;
        $self['exchange'] = $exchange;

        return $self;
    }

    /**
     * Stock ticker symbol.
     */
    public function withTicker(string $ticker): self
    {
        $self = clone $this;
        $self['ticker'] = $ticker;

        return $self;
    }
}
