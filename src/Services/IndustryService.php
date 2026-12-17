<?php

declare(strict_types=1);

namespace ContextDev\Services;

use ContextDev\Client;
use ContextDev\Core\Exceptions\APIException;
use ContextDev\Core\Util;
use ContextDev\Industry\IndustryGetNaicsResponse;
use ContextDev\Industry\IndustryGetSicResponse;
use ContextDev\Industry\IndustryRetrieveNaicsParams\TimeoutOpts;
use ContextDev\Industry\IndustryRetrieveNaicsParams\Zdr;
use ContextDev\Industry\IndustryRetrieveSicParams\Type;
use ContextDev\RequestOptions;
use ContextDev\ServiceContracts\IndustryContract;

/**
 * Turn websites into structured data, competitor lists, and font files.
 *
 * @phpstan-import-type TimeoutOptsShape from \ContextDev\Industry\IndustryRetrieveNaicsParams\TimeoutOpts
 * @phpstan-import-type TimeoutOptsShape from \ContextDev\Industry\IndustryRetrieveSicParams\TimeoutOpts as TimeoutOptsShape1
 * @phpstan-import-type RequestOpts from \ContextDev\RequestOptions
 */
final class IndustryService implements IndustryContract
{
    /**
     * @api
     */
    public IndustryRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new IndustryRawService($client);
    }

    /**
     * @deprecated
     *
     * @api
     *
     * Turn a company's domain or name into NAICS industry codes, with a confidence level for each.
     *
     * @param string $input domain or name of the company to classify
     * @param int $maxResults Maximum number of codes to return, from 1 to 10. Defaults to 5.
     * @param int $minResults Minimum number of codes to return. Defaults to 1.
     * @param list<string> $tags Comma-separated labels, such as `production,team-alpha`. Filter usage and logs by them.
     * @param TimeoutOpts|TimeoutOptsShape $timeoutOpts how long to wait, and what to return when time runs out
     * @param Zdr|value-of<Zdr> $zdr `enabled` turns on zero data retention. Returns 403 `ZDR_NOT_ENABLED` unless your organization has ZDR.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveNaics(
        string $input,
        int $maxResults = 5,
        int $minResults = 1,
        ?array $tags = null,
        TimeoutOpts|array|null $timeoutOpts = null,
        Zdr|string $zdr = 'disabled',
        RequestOptions|array|null $requestOptions = null,
    ): IndustryGetNaicsResponse {
        $params = Util::removeNulls(
            [
                'input' => $input,
                'maxResults' => $maxResults,
                'minResults' => $minResults,
                'tags' => $tags,
                'timeoutOpts' => $timeoutOpts,
                'zdr' => $zdr,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieveNaics(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @deprecated
     *
     * @api
     *
     * Turn a company's domain or name into SIC industry codes, with a confidence level for each. Choose the original 1987 codes or the latest SEC list.
     *
     * @param string $input domain or name of the company to classify
     * @param int $maxResults Maximum number of codes to return, from 1 to 10. Defaults to 5.
     * @param int $minResults Minimum number of codes to return. Defaults to 1.
     * @param list<string> $tags Comma-separated labels, such as `production,team-alpha`. Filter usage and logs by them.
     * @param \ContextDev\Industry\IndustryRetrieveSicParams\TimeoutOpts|TimeoutOptsShape1 $timeoutOpts how long to wait, and what to return when time runs out
     * @param Type|value-of<Type> $type SIC list to use: `original_sic` (1987) or `latest_sec` (the current SEC list)
     * @param \ContextDev\Industry\IndustryRetrieveSicParams\Zdr|value-of<\ContextDev\Industry\IndustryRetrieveSicParams\Zdr> $zdr `enabled` turns on zero data retention. Returns 403 `ZDR_NOT_ENABLED` unless your organization has ZDR.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveSic(
        string $input,
        int $maxResults = 5,
        int $minResults = 1,
        ?array $tags = null,
        \ContextDev\Industry\IndustryRetrieveSicParams\TimeoutOpts|array|null $timeoutOpts = null,
        Type|string $type = 'original_sic',
        \ContextDev\Industry\IndustryRetrieveSicParams\Zdr|string $zdr = 'disabled',
        RequestOptions|array|null $requestOptions = null,
    ): IndustryGetSicResponse {
        $params = Util::removeNulls(
            [
                'input' => $input,
                'maxResults' => $maxResults,
                'minResults' => $minResults,
                'tags' => $tags,
                'timeoutOpts' => $timeoutOpts,
                'type' => $type,
                'zdr' => $zdr,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieveSic(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
