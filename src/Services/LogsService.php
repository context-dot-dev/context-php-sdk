<?php

declare(strict_types=1);

namespace ContextDev\Services;

use ContextDev\Client;
use ContextDev\Core\Exceptions\APIException;
use ContextDev\Core\Util;
use ContextDev\Logs\LogGetResponse;
use ContextDev\Logs\LogListResponse;
use ContextDev\RequestOptions;
use ContextDev\ServiceContracts\LogsContract;

/**
 * See what your organization sent, what came back, and what it cost.
 *
 * @phpstan-import-type RequestOpts from \ContextDev\RequestOptions
 */
final class LogsService implements LogsContract
{
    /**
     * @api
     */
    public LogsRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new LogsRawService($client);
    }

    /**
     * @api
     *
     * Open any request to see what you sent, what came back, how long it took, and what it cost.
     *
     * New requests take a few seconds to appear. If you get a 404 `NOT_FOUND` right after a request, retry shortly.
     *
     * @param string $requestID ID of the request, from its response's `request_id` or `X-Request-Id` header
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $requestID,
        RequestOptions|array|null $requestOptions = null
    ): LogGetResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($requestID, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * See your organization's API requests in one searchable feed, newest first. Filter by endpoint, key, status, error, tag, or text. Includes batches and monitor runs.
     *
     * @param string $errorCode filter by the `error_code` returned in the response
     * @param bool $errorsOnly return only requests that failed with a 4xx or 5xx status
     * @param \DateTimeInterface $from Return requests at or after this time. Defaults to 24 hours before `to`.
     * @param string $keyID filter by the ID of the API key that made the request
     * @param int $limit maximum number of log entries to return per page
     * @param int $page page number, starting at 1
     * @param string $path filter by endpoint path, with or without the `/v1` prefix
     * @param string $search Text to find in the request query or body, such as a domain. Not case-sensitive.
     * @param int $statusCode filter by exact HTTP status code
     * @param string $tags Comma-separated tags. Returns requests that have any of them. Up to 20.
     * @param \DateTimeInterface $to Return requests at or before this time. Defaults to now.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function list(
        ?string $errorCode = null,
        bool $errorsOnly = false,
        ?\DateTimeInterface $from = null,
        ?string $keyID = null,
        int $limit = 50,
        int $page = 1,
        ?string $path = null,
        ?string $search = null,
        ?int $statusCode = null,
        ?string $tags = null,
        ?\DateTimeInterface $to = null,
        RequestOptions|array|null $requestOptions = null,
    ): LogListResponse {
        $params = Util::removeNulls(
            [
                'errorCode' => $errorCode,
                'errorsOnly' => $errorsOnly,
                'from' => $from,
                'keyID' => $keyID,
                'limit' => $limit,
                'page' => $page,
                'path' => $path,
                'search' => $search,
                'statusCode' => $statusCode,
                'tags' => $tags,
                'to' => $to,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
