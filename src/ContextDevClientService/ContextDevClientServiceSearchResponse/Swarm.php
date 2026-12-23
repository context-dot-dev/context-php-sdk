<?php

declare(strict_types=1);

namespace ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse;

use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * @phpstan-type SwarmShape = array{
 *   id: string, duplicatesSkipped: int, exhausted: bool
 * }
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

    #[Required('duplicates_skipped')]
    public int $duplicatesSkipped;

    /**
     * No remaining candidates in this retrieval window and no next page.
     */
    #[Required]
    public bool $exhausted;

    /**
     * `new Swarm()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Swarm::with(id: ..., duplicatesSkipped: ..., exhausted: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Swarm)->withID(...)->withDuplicatesSkipped(...)->withExhausted(...)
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
        string $id,
        int $duplicatesSkipped,
        bool $exhausted
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['duplicatesSkipped'] = $duplicatesSkipped;
        $self['exhausted'] = $exhausted;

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

    public function withDuplicatesSkipped(int $duplicatesSkipped): self
    {
        $self = clone $this;
        $self['duplicatesSkipped'] = $duplicatesSkipped;

        return $self;
    }

    /**
     * No remaining candidates in this retrieval window and no next page.
     */
    public function withExhausted(bool $exhausted): self
    {
        $self = clone $this;
        $self['exhausted'] = $exhausted;

        return $self;
    }
}
