<?php

declare(strict_types=1);

namespace ContextDev\ContextDevSearchParams;

use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * Return only results not yet claimed by this swarm in the last 24 hours. Requires authentication and is unavailable with zero data retention.
 *
 * @phpstan-type SwarmShape = array{id: string}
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
    public static function with(string $id): self
    {
        $self = new self;

        $self['id'] = $id;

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
}
