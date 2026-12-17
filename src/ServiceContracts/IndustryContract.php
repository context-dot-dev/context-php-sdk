<?php

declare(strict_types=1);

namespace ContextDev\ServiceContracts;

use ContextDev\Core\Exceptions\APIException;
use ContextDev\Industry\IndustryGetNaicsResponse;
use ContextDev\Industry\IndustryGetSicResponse;
use ContextDev\Industry\IndustryRetrieveNaicsParams\TimeoutOpts;
use ContextDev\Industry\IndustryRetrieveNaicsParams\Zdr;
use ContextDev\Industry\IndustryRetrieveSicParams\Type;
use ContextDev\RequestOptions;

/**
 * @phpstan-import-type TimeoutOptsShape from \ContextDev\Industry\IndustryRetrieveNaicsParams\TimeoutOpts
 * @phpstan-import-type TimeoutOptsShape from \ContextDev\Industry\IndustryRetrieveSicParams\TimeoutOpts as TimeoutOptsShape1
 * @phpstan-import-type RequestOpts from \ContextDev\RequestOptions
 */
interface IndustryContract
{
    /**
     * @deprecated
     *
     * @api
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
    ): IndustryGetNaicsResponse;

    /**
     * @deprecated
     *
     * @api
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
    ): IndustryGetSicResponse;
}
