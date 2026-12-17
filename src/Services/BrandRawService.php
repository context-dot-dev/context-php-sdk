<?php

declare(strict_types=1);

namespace ContextDev\Services;

use ContextDev\Brand\BrandGetResponse;
use ContextDev\Brand\BrandLookupParams;
use ContextDev\Brand\BrandLookupResponse;
use ContextDev\Brand\BrandRetrieveParams;
use ContextDev\Brand\BrandRetrieveParams\Country;
use ContextDev\Brand\BrandRetrieveParams\ForceLanguage;
use ContextDev\Brand\BrandRetrieveParams\TickerExchange;
use ContextDev\Brand\BrandRetrieveParams\TimeoutOpts;
use ContextDev\Brand\BrandRetrieveParams\Type;
use ContextDev\Brand\BrandRetrieveParams\Zdr;
use ContextDev\Brand\BrandSearchParams;
use ContextDev\Brand\BrandSearchParams\Language;
use ContextDev\Brand\BrandSearchParams\QueryBy;
use ContextDev\Brand\BrandSearchResponse;
use ContextDev\Client;
use ContextDev\Core\Contracts\BaseResponse;
use ContextDev\Core\Exceptions\APIException;
use ContextDev\RequestOptions;
use ContextDev\ServiceContracts\BrandRawContract;

/**
 * Get a company's logos, colors, fonts, website styles, and social links from a single identifier.
 *
 * @phpstan-import-type TimeoutOptsShape from \ContextDev\Brand\BrandRetrieveParams\TimeoutOpts
 * @phpstan-import-type MccShape from \ContextDev\Brand\BrandRetrieveParams\Mcc
 * @phpstan-import-type PhoneShape from \ContextDev\Brand\BrandRetrieveParams\Phone
 * @phpstan-import-type TimeoutOptsShape from \ContextDev\Brand\BrandLookupParams\TimeoutOpts as TimeoutOptsShape1
 * @phpstan-import-type MccShape from \ContextDev\Brand\BrandLookupParams\Mcc as MccShape1
 * @phpstan-import-type PhoneShape from \ContextDev\Brand\BrandLookupParams\Phone as PhoneShape1
 * @phpstan-import-type RequestOpts from \ContextDev\RequestOptions
 */
final class BrandRawService implements BrandRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @deprecated Use client.brand.lookup() instead.
     *
     * @api
     *
     * Turn a domain, name, email, ticker, URL, or card transaction into a brand: logos, colors, backdrops, social links, and company details.
     *
     * @param array{
     *   domain: string,
     *   type: Type|value-of<Type>,
     *   forceLanguage?: value-of<ForceLanguage>,
     *   maxAgeMs?: int,
     *   maxSpeed?: bool,
     *   policies?: list<string>,
     *   tags?: list<string>,
     *   timeoutOpts?: TimeoutOpts|TimeoutOptsShape,
     *   zdr?: Zdr|value-of<Zdr>,
     *   name: string,
     *   country?: value-of<Country>,
     *   email: string,
     *   ticker: string,
     *   tickerExchange?: value-of<TickerExchange>,
     *   directURL: string,
     *   transactionInfo: string,
     *   city?: string,
     *   highConfidenceOnly?: bool,
     *   mcc?: MccShape,
     *   phone?: PhoneShape,
     * }|BrandRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BrandGetResponse>
     *
     * @throws APIException
     */
    public function retrieve(
        array|BrandRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = BrandRetrieveParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'brand/retrieve',
            body: (object) $parsed,
            options: $options,
            convert: BrandGetResponse::class,
        );
    }

    /**
     * @api
     *
     * Turn a domain, name, email, ticker, URL, or card transaction into a complete brand: logos, colors, fonts, website styles, social links, and company details.
     *
     * @param array{
     *   domain: string,
     *   type: BrandLookupParams\Type|value-of<BrandLookupParams\Type>,
     *   forceLanguage?: value-of<BrandLookupParams\ForceLanguage>,
     *   maxAgeMs?: int,
     *   maxSpeed?: bool,
     *   policies?: list<string>,
     *   tags?: list<string>,
     *   timeoutOpts?: BrandLookupParams\TimeoutOpts|TimeoutOptsShape1,
     *   zdr?: BrandLookupParams\Zdr|value-of<BrandLookupParams\Zdr>,
     *   name: string,
     *   country?: value-of<BrandLookupParams\Country>,
     *   email: string,
     *   ticker: string,
     *   tickerExchange?: value-of<BrandLookupParams\TickerExchange>,
     *   directURL: string,
     *   transactionInfo: string,
     *   city?: string,
     *   highConfidenceOnly?: bool,
     *   mcc?: MccShape1,
     *   phone?: PhoneShape1,
     * }|BrandLookupParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BrandLookupResponse>
     *
     * @throws APIException
     */
    public function lookup(
        array|BrandLookupParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = BrandLookupParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'brand',
            body: (object) $parsed,
            options: $options,
            convert: BrandLookupResponse::class,
        );
    }

    /**
     * @api
     *
     * Add brand autocomplete to any search box. Get up to 10 brands as your user types, ranked by popularity, each with a ready-to-use logo.
     *
     * Pass a result's `domain` to `POST /brand` for the complete brand.
     *
     * @param array{
     *   query: string,
     *   autocomplete?: bool,
     *   country?: value-of<BrandSearchParams\Country>,
     *   language?: value-of<Language>,
     *   queryBy?: list<QueryBy|value-of<QueryBy>>,
     *   tags?: list<string>,
     *   typoTolerance?: int,
     * }|BrandSearchParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BrandSearchResponse>
     *
     * @throws APIException
     */
    public function search(
        array|BrandSearchParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = BrandSearchParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'brand/search',
            query: $parsed,
            options: $options,
            convert: BrandSearchResponse::class,
        );
    }
}
