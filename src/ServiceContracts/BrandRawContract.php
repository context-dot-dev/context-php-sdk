<?php

declare(strict_types=1);

namespace ContextDev\ServiceContracts;

use ContextDev\Brand\BrandGetResponse;
use ContextDev\Brand\BrandLookupParams;
use ContextDev\Brand\BrandLookupResponse;
use ContextDev\Brand\BrandRetrieveParams;
use ContextDev\Brand\BrandSearchParams;
use ContextDev\Brand\BrandSearchResponse;
use ContextDev\Core\Contracts\BaseResponse;
use ContextDev\Core\Exceptions\APIException;
use ContextDev\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \ContextDev\RequestOptions
 */
interface BrandRawContract
{
    /**
     * @deprecated Use client.brand.lookup() instead.
     *
     * @api
     *
     * @param array<string,mixed>|BrandRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BrandGetResponse>
     *
     * @throws APIException
     */
    public function retrieve(
        array|BrandRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|BrandLookupParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BrandLookupResponse>
     *
     * @throws APIException
     */
    public function lookup(
        array|BrandLookupParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|BrandSearchParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BrandSearchResponse>
     *
     * @throws APIException
     */
    public function search(
        array|BrandSearchParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
