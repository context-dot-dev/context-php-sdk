<?php

declare(strict_types=1);

namespace ContextDev\ContextDevClientService;

use ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\KeyMetadata;
use ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result;
use ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Swarm;
use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type ResultShape from \ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result
 * @phpstan-import-type KeyMetadataShape from \ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\KeyMetadata
 * @phpstan-import-type SwarmShape from \ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Swarm
 *
 * @phpstan-type ContextDevClientServiceSearchResponseShape = array{
 *   nextCursor: string|null,
 *   requestID: string,
 *   results: list<Result|ResultShape>,
 *   keyMetadata?: null|KeyMetadata|KeyMetadataShape,
 *   swarm?: null|Swarm|SwarmShape,
 * }
 */
final class ContextDevClientServiceSearchResponse implements BaseModel
{
    /** @use SdkModel<ContextDevClientServiceSearchResponseShape> */
    use SdkModel;

    /**
     * Pass as `cursor` to fetch the next page. `null` on the last page, and always on `web`.
     */
    #[Required('next_cursor')]
    public ?string $nextCursor;

    /**
     * Unique ID of this request, also in `X-Request-Id`. Include it when contacting support.
     */
    #[Required('request_id')]
    public string $requestID;

    /**
     * Results, best match first.
     *
     * @var list<Result> $results
     */
    #[Required(list: Result::class)]
    public array $results;

    /**
     * Credits this request used and your remaining balance.
     */
    #[Optional('key_metadata')]
    public ?KeyMetadata $keyMetadata;

    #[Optional]
    public ?Swarm $swarm;

    /**
     * `new ContextDevClientServiceSearchResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ContextDevClientServiceSearchResponse::with(
     *   nextCursor: ..., requestID: ..., results: ...
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ContextDevClientServiceSearchResponse)
     *   ->withNextCursor(...)
     *   ->withRequestID(...)
     *   ->withResults(...)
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
     * @param list<Result|ResultShape> $results
     * @param KeyMetadata|KeyMetadataShape|null $keyMetadata
     * @param Swarm|SwarmShape|null $swarm
     */
    public static function with(
        ?string $nextCursor,
        string $requestID,
        array $results,
        KeyMetadata|array|null $keyMetadata = null,
        Swarm|array|null $swarm = null,
    ): self {
        $self = new self;

        $self['nextCursor'] = $nextCursor;
        $self['requestID'] = $requestID;
        $self['results'] = $results;

        null !== $keyMetadata && $self['keyMetadata'] = $keyMetadata;
        null !== $swarm && $self['swarm'] = $swarm;

        return $self;
    }

    /**
     * Pass as `cursor` to fetch the next page. `null` on the last page, and always on `web`.
     */
    public function withNextCursor(?string $nextCursor): self
    {
        $self = clone $this;
        $self['nextCursor'] = $nextCursor;

        return $self;
    }

    /**
     * Unique ID of this request, also in `X-Request-Id`. Include it when contacting support.
     */
    public function withRequestID(string $requestID): self
    {
        $self = clone $this;
        $self['requestID'] = $requestID;

        return $self;
    }

    /**
     * Results, best match first.
     *
     * @param list<Result|ResultShape> $results
     */
    public function withResults(array $results): self
    {
        $self = clone $this;
        $self['results'] = $results;

        return $self;
    }

    /**
     * Credits this request used and your remaining balance.
     *
     * @param KeyMetadata|KeyMetadataShape $keyMetadata
     */
    public function withKeyMetadata(KeyMetadata|array $keyMetadata): self
    {
        $self = clone $this;
        $self['keyMetadata'] = $keyMetadata;

        return $self;
    }

    /**
     * @param Swarm|SwarmShape $swarm
     */
    public function withSwarm(Swarm|array $swarm): self
    {
        $self = clone $this;
        $self['swarm'] = $swarm;

        return $self;
    }
}
