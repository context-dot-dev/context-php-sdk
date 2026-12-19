<?php

declare(strict_types=1);

namespace ContextDev\Batch;

use ContextDev\Batch\BatchClearStorageResponse\KeyMetadata;
use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type KeyMetadataShape from \ContextDev\Batch\BatchClearStorageResponse\KeyMetadata
 *
 * @phpstan-type BatchClearStorageResponseShape = array{
 *   requestID: string,
 *   storage: null|null,
 *   keyMetadata?: null|KeyMetadata|KeyMetadataShape,
 * }
 */
final class BatchClearStorageResponse implements BaseModel
{
    /** @use SdkModel<BatchClearStorageResponseShape> */
    use SdkModel;

    /**
     * Unique ID of this request, also in `X-Request-Id`. Include it when contacting support.
     */
    #[Required('request_id')]
    public string $requestID;

    /**
     * Always `null` after clearing the default.
     *
     * @var null|null $storage
     */
    #[Required]
    public null $storage;

    /**
     * Credits this request used and your remaining balance.
     */
    #[Optional('key_metadata')]
    public ?KeyMetadata $keyMetadata;

    /**
     * `new BatchClearStorageResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BatchClearStorageResponse::with(requestID: ..., storage: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BatchClearStorageResponse)->withRequestID(...)->withStorage(...)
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
     * @param null|null $storage
     * @param KeyMetadata|KeyMetadataShape|null $keyMetadata
     */
    public static function with(
        string $requestID,
        null $storage,
        KeyMetadata|array|null $keyMetadata = null
    ): self {
        $self = new self;

        $self['requestID'] = $requestID;
        $self['storage'] = $storage;

        null !== $keyMetadata && $self['keyMetadata'] = $keyMetadata;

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
     * Always `null` after clearing the default.
     *
     * @param null|null $storage
     */
    public function withStorage(null $storage): self
    {
        $self = clone $this;
        $self['storage'] = $storage;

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
}
