<?php

declare(strict_types=1);

namespace ContextDev\Services;

use ContextDev\Brand\BrandGetResponse;
use ContextDev\Brand\BrandLookupResponse;
use ContextDev\Brand\BrandRetrieveParams\Country;
use ContextDev\Brand\BrandRetrieveParams\ForceLanguage;
use ContextDev\Brand\BrandRetrieveParams\TickerExchange;
use ContextDev\Brand\BrandRetrieveParams\TimeoutOpts;
use ContextDev\Brand\BrandRetrieveParams\Type;
use ContextDev\Brand\BrandRetrieveParams\Zdr;
use ContextDev\Brand\BrandSearchParams\Language;
use ContextDev\Brand\BrandSearchParams\QueryBy;
use ContextDev\Brand\BrandSearchResponse;
use ContextDev\Client;
use ContextDev\Core\Exceptions\APIException;
use ContextDev\Core\Util;
use ContextDev\RequestOptions;
use ContextDev\ServiceContracts\BrandContract;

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
final class BrandService implements BrandContract
{
    /**
     * @api
     */
    public BrandRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new BrandRawService($client);
    }

    /**
     * @deprecated Use client.brand.lookup() instead.
     *
     * @api
     *
     * Turn a domain, name, email, ticker, URL, or card transaction into a brand: logos, colors, backdrops, social links, and company details.
     *
     * @param string $domain Domain of the brand, such as `stripe.com`.
     * @param Type|value-of<Type> $type set to `by_transaction` to identify the merchant behind a transaction descriptor
     * @param string $name company name, such as `Apple Inc`
     * @param string $email Work email address, such as `jane@stripe.com`. The brand is looked up from its domain.
     * @param string $ticker stock ticker symbol, such as `AAPL`
     * @param string $directURL Full `http` or `https` URL of the page to read, such as `https://stripe.com/enterprise`.
     * @param string $transactionInfo transaction descriptor from a card or bank statement, such as `SQ *COFFEE SHOP`
     * @param ForceLanguage|value-of<ForceLanguage>|null $forceLanguage translate the brand's `title`, `description`, and `slogan` into this language
     * @param int $maxAgeMs Maximum age of cached brand data, in milliseconds. `0` always fetches fresh. Defaults to 90 days, capped at 1 year.
     * @param bool $maxSpeed skip slower enrichment for a faster, less detailed response
     * @param list<string> $policies IDs of access policies to apply. A URL must pass all of them. Access policies must be enabled for your organization.
     * @param list<string> $tags Labels for this request. Filter usage and logs by them in the dashboard or with `GET /org/logs`.
     * @param TimeoutOpts|TimeoutOptsShape $timeoutOpts how long to wait, and what to return when time runs out
     * @param Zdr|value-of<Zdr> $zdr `enabled` keeps this request out of logs and traces, and its content out of usage logs. Brand data and hosted assets may still be stored. Needs ZDR on your organization, or returns 403 `ZDR_NOT_ENABLED`.
     * @param Country|value-of<Country> $country lowercase ISO 3166-1 alpha-2 country code, such as `us`
     * @param TickerExchange|value-of<TickerExchange> $tickerExchange stock exchange code, such as `NASDAQ` or `LSE`
     * @param string $city City where the transaction took place. Brands in this city are preferred.
     * @param bool $highConfidenceOnly run extra checks so you only get a brand that matches with high confidence
     * @param MccShape $mcc Merchant Category Code (MCC) from the transaction. Helps identify the type of business.
     * @param PhoneShape $phone Merchant phone number from the transaction. Helps confirm the match.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $domain,
        Type|string $type,
        string $name,
        string $email,
        string $ticker,
        string $directURL,
        string $transactionInfo,
        ForceLanguage|string|null $forceLanguage = null,
        ?int $maxAgeMs = null,
        ?bool $maxSpeed = null,
        ?array $policies = null,
        ?array $tags = null,
        TimeoutOpts|array|null $timeoutOpts = null,
        Zdr|string|null $zdr = null,
        Country|string|null $country = null,
        TickerExchange|string|null $tickerExchange = null,
        ?string $city = null,
        ?bool $highConfidenceOnly = null,
        string|float|null $mcc = null,
        string|float|null $phone = null,
        RequestOptions|array|null $requestOptions = null,
    ): BrandGetResponse {
        $params = Util::removeNulls(
            [
                'domain' => $domain,
                'type' => $type,
                'forceLanguage' => $forceLanguage,
                'maxAgeMs' => $maxAgeMs,
                'maxSpeed' => $maxSpeed,
                'policies' => $policies,
                'tags' => $tags,
                'timeoutOpts' => $timeoutOpts,
                'zdr' => $zdr,
                'name' => $name,
                'country' => $country,
                'email' => $email,
                'ticker' => $ticker,
                'tickerExchange' => $tickerExchange,
                'directURL' => $directURL,
                'transactionInfo' => $transactionInfo,
                'city' => $city,
                'highConfidenceOnly' => $highConfidenceOnly,
                'mcc' => $mcc,
                'phone' => $phone,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Turn a domain, name, email, ticker, URL, or card transaction into a complete brand: logos, colors, fonts, website styles, social links, and company details.
     *
     * @param string $domain Domain of the brand, such as `stripe.com`.
     * @param \ContextDev\Brand\BrandLookupParams\Type|value-of<\ContextDev\Brand\BrandLookupParams\Type> $type set to `by_transaction` to identify the merchant behind a transaction descriptor
     * @param string $name company name, such as `Apple Inc`
     * @param string $email Work email address, such as `jane@stripe.com`. The brand is looked up from its domain.
     * @param string $ticker stock ticker symbol, such as `AAPL`
     * @param string $directURL Full `http` or `https` URL of the page to read, such as `https://stripe.com/enterprise`.
     * @param string $transactionInfo transaction descriptor from a card or bank statement, such as `SQ *COFFEE SHOP`
     * @param \ContextDev\Brand\BrandLookupParams\ForceLanguage|value-of<\ContextDev\Brand\BrandLookupParams\ForceLanguage>|null $forceLanguage translate the brand's `title`, `description`, and `slogan` into this language
     * @param int $maxAgeMs Maximum age of cached brand data, in milliseconds. `0` always fetches fresh. Defaults to 90 days, capped at 1 year.
     * @param bool $maxSpeed skip slower enrichment for a faster, less detailed response
     * @param list<string> $policies IDs of access policies to apply. A URL must pass all of them. Access policies must be enabled for your organization.
     * @param list<string> $tags Labels for this request. Filter usage and logs by them in the dashboard or with `GET /org/logs`.
     * @param \ContextDev\Brand\BrandLookupParams\TimeoutOpts|TimeoutOptsShape1 $timeoutOpts how long to wait, and what to return when time runs out
     * @param \ContextDev\Brand\BrandLookupParams\Zdr|value-of<\ContextDev\Brand\BrandLookupParams\Zdr> $zdr `enabled` keeps this request out of logs and traces, and its content out of usage logs. Brand data and hosted assets may still be stored. Needs ZDR on your organization, or returns 403 `ZDR_NOT_ENABLED`.
     * @param \ContextDev\Brand\BrandLookupParams\Country|value-of<\ContextDev\Brand\BrandLookupParams\Country> $country lowercase ISO 3166-1 alpha-2 country code, such as `us`
     * @param \ContextDev\Brand\BrandLookupParams\TickerExchange|value-of<\ContextDev\Brand\BrandLookupParams\TickerExchange> $tickerExchange stock exchange code, such as `NASDAQ` or `LSE`
     * @param string $city City where the transaction took place. Brands in this city are preferred.
     * @param bool $highConfidenceOnly run extra checks so you only get a brand that matches with high confidence
     * @param MccShape1 $mcc Merchant Category Code (MCC) from the transaction. Helps identify the type of business.
     * @param PhoneShape1 $phone Merchant phone number from the transaction. Helps confirm the match.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function lookup(
        string $domain,
        \ContextDev\Brand\BrandLookupParams\Type|string $type,
        string $name,
        string $email,
        string $ticker,
        string $directURL,
        string $transactionInfo,
        \ContextDev\Brand\BrandLookupParams\ForceLanguage|string|null $forceLanguage = null,
        ?int $maxAgeMs = null,
        ?bool $maxSpeed = null,
        ?array $policies = null,
        ?array $tags = null,
        \ContextDev\Brand\BrandLookupParams\TimeoutOpts|array|null $timeoutOpts = null,
        \ContextDev\Brand\BrandLookupParams\Zdr|string|null $zdr = null,
        \ContextDev\Brand\BrandLookupParams\Country|string|null $country = null,
        \ContextDev\Brand\BrandLookupParams\TickerExchange|string|null $tickerExchange = null,
        ?string $city = null,
        ?bool $highConfidenceOnly = null,
        string|float|null $mcc = null,
        string|float|null $phone = null,
        RequestOptions|array|null $requestOptions = null,
    ): BrandLookupResponse {
        $params = Util::removeNulls(
            [
                'domain' => $domain,
                'type' => $type,
                'forceLanguage' => $forceLanguage,
                'maxAgeMs' => $maxAgeMs,
                'maxSpeed' => $maxSpeed,
                'policies' => $policies,
                'tags' => $tags,
                'timeoutOpts' => $timeoutOpts,
                'zdr' => $zdr,
                'name' => $name,
                'country' => $country,
                'email' => $email,
                'ticker' => $ticker,
                'tickerExchange' => $tickerExchange,
                'directURL' => $directURL,
                'transactionInfo' => $transactionInfo,
                'city' => $city,
                'highConfidenceOnly' => $highConfidenceOnly,
                'mcc' => $mcc,
                'phone' => $phone,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->lookup(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Add brand autocomplete to any search box. Get up to 10 brands as your user types, ranked by popularity, each with a ready-to-use logo.
     *
     * Pass a result's `domain` to `POST /brand` for the complete brand.
     *
     * @param string $query Text the user has typed so far, such as `stri`, `stripe`, or `stripe.com`.
     * @param bool $autocomplete Match as the user types, so `stri` finds Stripe. Set to `false` to match whole words only.
     * @param \ContextDev\Brand\BrandSearchParams\Country|value-of<\ContextDev\Brand\BrandSearchParams\Country> $country only return brands in this country, as an uppercase ISO 3166-1 alpha-2 code such as `US` or `GB`
     * @param Language|value-of<Language> $language only return brands with this primary language, such as `english` or `french`
     * @param list<QueryBy|value-of<QueryBy>> $queryBy fields to search: `name`, `domain`, or both, as a comma-separated list
     * @param list<string> $tags Comma-separated labels, such as `production,team-alpha`. Filter usage and logs by them.
     * @param int $typoTolerance How many typos to allow. `0` requires exact spelling.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function search(
        string $query,
        bool $autocomplete = true,
        \ContextDev\Brand\BrandSearchParams\Country|string|null $country = null,
        Language|string|null $language = null,
        array $queryBy = ['name', 'domain'],
        ?array $tags = null,
        int $typoTolerance = 0,
        RequestOptions|array|null $requestOptions = null,
    ): BrandSearchResponse {
        $params = Util::removeNulls(
            [
                'query' => $query,
                'autocomplete' => $autocomplete,
                'country' => $country,
                'language' => $language,
                'queryBy' => $queryBy,
                'tags' => $tags,
                'typoTolerance' => $typoTolerance,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->search(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
