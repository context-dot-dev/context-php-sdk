<?php

declare(strict_types=1);

namespace ContextDev\Batch\BatchSubmitParams\Input\Scrape\Data\SharedParams;

use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * Your own HTTP proxy. The page is fetched only through it, uncached. Can't be combined with `country`, `profile`, `productParams.dedupeImages`, or prebuilt parsers other than `emails`, `phone-numbers`, and `links`.
 *
 * @phpstan-type CustomProxyShape = array{
 *   host: string, port: int, password?: string|null, username?: string|null
 * }
 */
final class CustomProxy implements BaseModel
{
    /** @use SdkModel<CustomProxyShape> */
    use SdkModel;

    /**
     * Public hostname or IPv4 address of the proxy, without protocol or port.
     */
    #[Required]
    public string $host;

    /**
     * Port the proxy listens on, from 1 to 65535.
     */
    #[Required]
    public int $port;

    /**
     * Password for proxy authentication, if it needs one.
     */
    #[Optional]
    public ?string $password;

    /**
     * Username for proxy authentication, if it needs one.
     */
    #[Optional]
    public ?string $username;

    /**
     * `new CustomProxy()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * CustomProxy::with(host: ..., port: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new CustomProxy)->withHost(...)->withPort(...)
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
        string $host,
        int $port,
        ?string $password = null,
        ?string $username = null
    ): self {
        $self = new self;

        $self['host'] = $host;
        $self['port'] = $port;

        null !== $password && $self['password'] = $password;
        null !== $username && $self['username'] = $username;

        return $self;
    }

    /**
     * Public hostname or IPv4 address of the proxy, without protocol or port.
     */
    public function withHost(string $host): self
    {
        $self = clone $this;
        $self['host'] = $host;

        return $self;
    }

    /**
     * Port the proxy listens on, from 1 to 65535.
     */
    public function withPort(int $port): self
    {
        $self = clone $this;
        $self['port'] = $port;

        return $self;
    }

    /**
     * Password for proxy authentication, if it needs one.
     */
    public function withPassword(string $password): self
    {
        $self = clone $this;
        $self['password'] = $password;

        return $self;
    }

    /**
     * Username for proxy authentication, if it needs one.
     */
    public function withUsername(string $username): self
    {
        $self = clone $this;
        $self['username'] = $username;

        return $self;
    }
}
