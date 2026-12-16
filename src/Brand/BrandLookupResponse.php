<?php

declare(strict_types=1);

namespace ContextDev\Brand;

use ContextDev\Brand\BrandLookupResponse\Brand;
use ContextDev\Brand\BrandLookupResponse\CacheMetadata;
use ContextDev\Brand\BrandLookupResponse\KeyMetadata;
use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type BrandShape from \ContextDev\Brand\BrandLookupResponse\Brand
 * @phpstan-import-type CacheMetadataShape from \ContextDev\Brand\BrandLookupResponse\CacheMetadata
 * @phpstan-import-type KeyMetadataShape from \ContextDev\Brand\BrandLookupResponse\KeyMetadata
 *
 * @phpstan-type BrandLookupResponseShape = array{
 *   brand: Brand|BrandShape,
 *   cacheMetadata: CacheMetadata|CacheMetadataShape,
 *   partial: bool,
 *   requestID: string,
 *   keyMetadata?: null|KeyMetadata|KeyMetadataShape,
 * }
 */
final class BrandLookupResponse implements BaseModel
{
    /** @use SdkModel<BrandLookupResponseShape> */
    use SdkModel;

    /**
     * The brand's identity, visual assets, website styles, and company details. Every field is always present: unknown values are `null` and empty lists are `[]`.
     */
    #[Required]
    public Brand $brand;

    /**
     * Cache status of this response.
     */
    #[Required('cache_metadata')]
    public CacheMetadata $cacheMetadata;

    /**
     * `true` when the `timeoutOpts` deadline ended processing early. Unfinished fields are `null` or empty.
     */
    #[Required]
    public bool $partial;

    /**
     * Unique ID of this request, also in `X-Request-Id`. Include it when contacting support.
     */
    #[Required('request_id')]
    public string $requestID;

    /**
     * Credits this request used and your remaining balance.
     */
    #[Optional('key_metadata')]
    public ?KeyMetadata $keyMetadata;

    /**
     * `new BrandLookupResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BrandLookupResponse::with(
     *   brand: ..., cacheMetadata: ..., partial: ..., requestID: ...
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BrandLookupResponse)
     *   ->withBrand(...)
     *   ->withCacheMetadata(...)
     *   ->withPartial(...)
     *   ->withRequestID(...)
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
     * @param Brand|BrandShape $brand
     * @param CacheMetadata|CacheMetadataShape $cacheMetadata
     * @param KeyMetadata|KeyMetadataShape|null $keyMetadata
     */
    public static function with(
        Brand|array $brand,
        CacheMetadata|array $cacheMetadata,
        bool $partial,
        string $requestID,
        KeyMetadata|array|null $keyMetadata = null,
    ): self {
        $self = new self;

        $self['brand'] = $brand;
        $self['cacheMetadata'] = $cacheMetadata;
        $self['partial'] = $partial;
        $self['requestID'] = $requestID;

        null !== $keyMetadata && $self['keyMetadata'] = $keyMetadata;

        return $self;
    }

    /**
     * The brand's identity, visual assets, website styles, and company details. Every field is always present: unknown values are `null` and empty lists are `[]`.
     *
     * @param Brand|BrandShape $brand
     */
    public function withBrand(Brand|array $brand): self
    {
        $self = clone $this;
        $self['brand'] = $brand;

        return $self;
    }

    /**
     * Cache status of this response.
     *
     * @param CacheMetadata|CacheMetadataShape $cacheMetadata
     */
    public function withCacheMetadata(CacheMetadata|array $cacheMetadata): self
    {
        $self = clone $this;
        $self['cacheMetadata'] = $cacheMetadata;

        return $self;
    }

    /**
     * `true` when the `timeoutOpts` deadline ended processing early. Unfinished fields are `null` or empty.
     */
    public function withPartial(bool $partial): self
    {
        $self = clone $this;
        $self['partial'] = $partial;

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
