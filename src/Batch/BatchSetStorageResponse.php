<?php

declare(strict_types=1);

namespace ContextDev\Batch;

use ContextDev\Batch\BatchSetStorageResponse\KeyMetadata;
use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type StorageShape from \ContextDev\Batch\Storage
 * @phpstan-import-type KeyMetadataShape from \ContextDev\Batch\BatchSetStorageResponse\KeyMetadata
 *
 * @phpstan-type BatchSetStorageResponseShape = array{
 *   requestID: string,
 *   storage: Storage|StorageShape,
 *   keyMetadata?: null|KeyMetadata|KeyMetadataShape,
 * }
 */
final class BatchSetStorageResponse implements BaseModel
{
    /** @use SdkModel<BatchSetStorageResponseShape> */
    use SdkModel;

    /**
     * Unique ID of this request, also in `X-Request-Id`. Include it when contacting support.
     */
    #[Required('request_id')]
    public string $requestID;

    /**
     * Amazon S3 destination for batch results. Allow the Context.dev delivery role to use `s3:PutObject` on the prefix only when `aws:PrincipalTag/organization_id` equals your Context.dev organization ID. Results remain available from `GET /batch/{batch_id}/results` even if an upload fails.
     */
    #[Required]
    public Storage $storage;

    /**
     * Credits this request used and your remaining balance.
     */
    #[Optional('key_metadata')]
    public ?KeyMetadata $keyMetadata;

    /**
     * `new BatchSetStorageResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BatchSetStorageResponse::with(requestID: ..., storage: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BatchSetStorageResponse)->withRequestID(...)->withStorage(...)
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
     * @param Storage|StorageShape $storage
     * @param KeyMetadata|KeyMetadataShape|null $keyMetadata
     */
    public static function with(
        string $requestID,
        Storage|array $storage,
        KeyMetadata|array|null $keyMetadata = null,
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
     * Amazon S3 destination for batch results. Allow the Context.dev delivery role to use `s3:PutObject` on the prefix only when `aws:PrincipalTag/organization_id` equals your Context.dev organization ID. Results remain available from `GET /batch/{batch_id}/results` even if an upload fails.
     *
     * @param Storage|StorageShape $storage
     */
    public function withStorage(Storage|array $storage): self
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
