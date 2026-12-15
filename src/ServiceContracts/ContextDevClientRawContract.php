<?php

declare(strict_types=1);

namespace ContextDev\ServiceContracts;

use ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse;
use ContextDev\ContextDevSearchParams;
use ContextDev\Core\Contracts\BaseResponse;
use ContextDev\Core\Exceptions\APIException;
use ContextDev\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \ContextDev\RequestOptions
 */
interface ContextDevClientRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|ContextDevSearchParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ContextDevClientServiceSearchResponse>
     *
     * @throws APIException
     */
    public function search(
        array|ContextDevSearchParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
