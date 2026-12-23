<?php

declare(strict_types=1);

namespace ContextDev\Web\WebScrapeParams;

use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * Reuse equivalent successful public scrapes at no additional charge for up to 24 hours, subject to maxAgeMs. Requires authentication. Unavailable with ZDR, credentials, custom proxies, actions, network capture or change detection.
 *
 * @phpstan-type SwarmShape = array{id: string, once?: bool|null}
 */
final class Swarm implements BaseModel
{
    /** @use SdkModel<SwarmShape> */
    use SdkModel;

    /**
     * Share this ID across agents in the same organization. Use a new ID for each research run.
     */
    #[Required]
    public string $id;

    /**
     * For a repeat, return only the swarm acknowledgment instead of the page.
     */
    #[Optional]
    public ?bool $once;

    /**
     * `new Swarm()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Swarm::with(id: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Swarm)->withID(...)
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
    public static function with(string $id, ?bool $once = null): self
    {
        $self = new self;

        $self['id'] = $id;

        null !== $once && $self['once'] = $once;

        return $self;
    }

    /**
     * Share this ID across agents in the same organization. Use a new ID for each research run.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * For a repeat, return only the swarm acknowledgment instead of the page.
     */
    public function withOnce(bool $once): self
    {
        $self = clone $this;
        $self['once'] = $once;

        return $self;
    }
}
