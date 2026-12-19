<?php

declare(strict_types=1);

namespace ContextDev\Batch;

use ContextDev\Batch\BatchSetStorageParams\Type;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Concerns\SdkParams;
use ContextDev\Core\Contracts\BaseModel;

/**
 * Save or replace the S3 destination for batches in your organization. Context.dev writes `.context-dev-write-check` under the prefix before saving. Batches without an explicit `storage` use this default when prepared. Requires `batches:write`.
 *
 * @see ContextDev\Services\BatchService::setStorage()
 *
 * @phpstan-type BatchSetStorageParamsShape = array{
 *   type: Type|value-of<Type>, url: string
 * }
 */
final class BatchSetStorageParams implements BaseModel
{
    /** @use SdkModel<BatchSetStorageParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Destination service for batch result files.
     *
     * @var value-of<Type> $type
     */
    #[Required(enum: Type::class)]
    public string $type;

    /**
     * S3 bucket and optional prefix. Each gzipped NDJSON file is written under the batch ID, for example `s3://my-bucket/context-dev/batch_9f2c8a/part-0.ndjson.gz`.
     */
    #[Required]
    public string $url;

    /**
     * `new BatchSetStorageParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BatchSetStorageParams::with(type: ..., url: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BatchSetStorageParams)->withType(...)->withURL(...)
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
     * @param Type|value-of<Type> $type
     */
    public static function with(Type|string $type, string $url): self
    {
        $self = new self;

        $self['type'] = $type;
        $self['url'] = $url;

        return $self;
    }

    /**
     * Destination service for batch result files.
     *
     * @param Type|value-of<Type> $type
     */
    public function withType(Type|string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * S3 bucket and optional prefix. Each gzipped NDJSON file is written under the batch ID, for example `s3://my-bucket/context-dev/batch_9f2c8a/part-0.ndjson.gz`.
     */
    public function withURL(string $url): self
    {
        $self = clone $this;
        $self['url'] = $url;

        return $self;
    }
}
