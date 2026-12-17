<?php

declare(strict_types=1);

namespace ContextDev\Services;

use ContextDev\Client;
use ContextDev\Core\Contracts\BaseResponse;
use ContextDev\Core\Exceptions\APIException;
use ContextDev\Industry\IndustryGetNaicsResponse;
use ContextDev\Industry\IndustryGetSicResponse;
use ContextDev\Industry\IndustryRetrieveNaicsParams;
use ContextDev\Industry\IndustryRetrieveNaicsParams\TimeoutOpts;
use ContextDev\Industry\IndustryRetrieveNaicsParams\Zdr;
use ContextDev\Industry\IndustryRetrieveSicParams;
use ContextDev\Industry\IndustryRetrieveSicParams\Type;
use ContextDev\RequestOptions;
use ContextDev\ServiceContracts\IndustryRawContract;

/**
 * Turn websites into structured data, competitor lists, and font files.
 *
 * @phpstan-import-type TimeoutOptsShape from \ContextDev\Industry\IndustryRetrieveNaicsParams\TimeoutOpts
 * @phpstan-import-type TimeoutOptsShape from \ContextDev\Industry\IndustryRetrieveSicParams\TimeoutOpts as TimeoutOptsShape1
 * @phpstan-import-type RequestOpts from \ContextDev\RequestOptions
 */
final class IndustryRawService implements IndustryRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @deprecated
     *
     * @api
     *
     * Turn a company's domain or name into NAICS industry codes, with a confidence level for each.
     *
     * @param array{
     *   input: string,
     *   maxResults?: int,
     *   minResults?: int,
     *   tags?: list<string>,
     *   timeoutOpts?: TimeoutOpts|TimeoutOptsShape,
     *   zdr?: Zdr|value-of<Zdr>,
     * }|IndustryRetrieveNaicsParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<IndustryGetNaicsResponse>
     *
     * @throws APIException
     */
    public function retrieveNaics(
        array|IndustryRetrieveNaicsParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = IndustryRetrieveNaicsParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'web/naics',
            query: $parsed,
            options: $options,
            convert: IndustryGetNaicsResponse::class,
        );
    }

    /**
     * @deprecated
     *
     * @api
     *
     * Turn a company's domain or name into SIC industry codes, with a confidence level for each. Choose the original 1987 codes or the latest SEC list.
     *
     * @param array{
     *   input: string,
     *   maxResults?: int,
     *   minResults?: int,
     *   tags?: list<string>,
     *   timeoutOpts?: IndustryRetrieveSicParams\TimeoutOpts|TimeoutOptsShape1,
     *   type?: Type|value-of<Type>,
     *   zdr?: IndustryRetrieveSicParams\Zdr|value-of<IndustryRetrieveSicParams\Zdr>,
     * }|IndustryRetrieveSicParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<IndustryGetSicResponse>
     *
     * @throws APIException
     */
    public function retrieveSic(
        array|IndustryRetrieveSicParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = IndustryRetrieveSicParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'web/sic',
            query: $parsed,
            options: $options,
            convert: IndustryGetSicResponse::class,
        );
    }
}
