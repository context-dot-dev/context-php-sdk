<?php

declare(strict_types=1);

namespace ContextDev\Batch\BatchSubmitParams\Input\Scrape\Data;

use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * URL patterns for the `network` output. Required when `formats.network` is `true`, and allowed only then.
 *
 * @phpstan-type NetworkParamsShape = array{urls: list<string>}
 */
final class NetworkParams implements BaseModel
{
    /** @use SdkModel<NetworkParamsShape> */
    use SdkModel;

    /**
     * Full-URL patterns where `*` matches any characters.
     *
     * @var list<string> $urls
     */
    #[Required(list: 'string')]
    public array $urls;

    /**
     * `new NetworkParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * NetworkParams::with(urls: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new NetworkParams)->withURLs(...)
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
     * @param list<string> $urls
     */
    public static function with(array $urls): self
    {
        $self = new self;

        $self['urls'] = $urls;

        return $self;
    }

    /**
     * Full-URL patterns where `*` matches any characters.
     *
     * @param list<string> $urls
     */
    public function withURLs(array $urls): self
    {
        $self = clone $this;
        $self['urls'] = $urls;

        return $self;
    }
}
