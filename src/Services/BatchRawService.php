<?php

declare(strict_types=1);

namespace ContextDev\Services;

use ContextDev\Batch\BatchCancelResponse;
use ContextDev\Batch\BatchClearStorageResponse;
use ContextDev\Batch\BatchDeleteResponse;
use ContextDev\Batch\BatchGetResponse;
use ContextDev\Batch\BatchGetResultsParams;
use ContextDev\Batch\BatchGetResultsResponse;
use ContextDev\Batch\BatchListParams;
use ContextDev\Batch\BatchListParams\SearchType;
use ContextDev\Batch\BatchListParams\Status;
use ContextDev\Batch\BatchListResponse;
use ContextDev\Batch\BatchSetStorageParams;
use ContextDev\Batch\BatchSetStorageParams\Type;
use ContextDev\Batch\BatchSetStorageResponse;
use ContextDev\Batch\BatchSubmitParams;
use ContextDev\Batch\BatchSubmitParams\Webhook;
use ContextDev\Batch\BatchSubmitResponse;
use ContextDev\Batch\Storage;
use ContextDev\Client;
use ContextDev\Core\Contracts\BaseResponse;
use ContextDev\Core\Exceptions\APIException;
use ContextDev\Core\Util;
use ContextDev\RequestOptions;
use ContextDev\ServiceContracts\BatchRawContract;

/**
 * Scrape up to 100,000 URLs or crawl a whole site in one request.
 *
 * @phpstan-import-type TagsShape from \ContextDev\Batch\BatchListParams\Tags
 * @phpstan-import-type InputShape from \ContextDev\Batch\BatchSubmitParams\Input
 * @phpstan-import-type StorageShape from \ContextDev\Batch\Storage
 * @phpstan-import-type WebhookShape from \ContextDev\Batch\BatchSubmitParams\Webhook
 * @phpstan-import-type RequestOpts from \ContextDev\RequestOptions
 */
final class BatchRawService implements BatchRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Track a batch as it runs: pages done, credits used, and download links when it finishes. Results are kept for 180 days.
     *
     * @param string $batchID ID of the batch
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BatchGetResponse>
     *
     * @throws APIException
     */
    public function retrieve(
        string $batchID,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['batch/%1$s', $batchID],
            options: $requestOptions,
            convert: BatchGetResponse::class,
        );
    }

    /**
     * @api
     *
     * See every batch you've run, newest first. Filter by status or tag, or search by ID, start URL, or domain.
     *
     * @param array{
     *   cursor?: string,
     *   limit?: int,
     *   q?: string,
     *   searchType?: SearchType|value-of<SearchType>,
     *   status?: Status|value-of<Status>,
     *   tags?: TagsShape,
     * }|BatchListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BatchListResponse>
     *
     * @throws APIException
     */
    public function list(
        array|BatchListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = BatchListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'batch/list',
            query: Util::array_transform_keys(
                $parsed,
                ['searchType' => 'search_type']
            ),
            options: $options,
            convert: BatchListResponse::class,
        );
    }

    /**
     * @api
     *
     * Permanently delete a finished batch and its results. Its webhook deliveries can no longer be retried.
     *
     * @param string $batchID ID of the batch
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BatchDeleteResponse>
     *
     * @throws APIException
     */
    public function delete(
        string $batchID,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['batch/%1$s', $batchID],
            options: $requestOptions,
            convert: BatchDeleteResponse::class,
        );
    }

    /**
     * @api
     *
     * Stop a batch and get your unused credits back. Pages already in progress finish first.
     *
     * @param string $batchID ID of the batch
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BatchCancelResponse>
     *
     * @throws APIException
     */
    public function cancel(
        string $batchID,
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['batch/%1$s/cancel', $batchID],
            options: $requestOptions,
            convert: BatchCancelResponse::class,
        );
    }

    /**
     * @api
     *
     * Remove the organization default. Batches can still specify their own `storage`. This leaves files in S3 and destinations for already prepared batches unchanged. Requires `batches:write`.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BatchClearStorageResponse>
     *
     * @throws APIException
     */
    public function clearStorage(
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: 'batch/storage',
            options: $requestOptions,
            convert: BatchClearStorageResponse::class,
        );
    }

    /**
     * @api
     *
     * Read a finished batch's results as JSON, page by page, in the same shape as `POST /web/scrape`. Results are kept for 180 days.
     *
     * @param string $batchID ID of the batch
     * @param array{cursor?: string, limit?: int}|BatchGetResultsParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BatchGetResultsResponse>
     *
     * @throws APIException
     */
    public function getResults(
        string $batchID,
        array|BatchGetResultsParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = BatchGetResultsParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['batch/%1$s/results', $batchID],
            query: $parsed,
            options: $options,
            convert: BatchGetResultsResponse::class,
        );
    }

    /**
     * @api
     *
     * Save or replace the S3 destination for batches in your organization. Context.dev writes `.context-dev-write-check` under the prefix before saving. Batches without an explicit `storage` use this default when prepared. Requires `batches:write`.
     *
     * @param array{
     *   type: Type|value-of<Type>, url: string
     * }|BatchSetStorageParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BatchSetStorageResponse>
     *
     * @throws APIException
     */
    public function setStorage(
        array|BatchSetStorageParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = BatchSetStorageParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'put',
            path: 'batch/storage',
            body: (object) $parsed,
            options: $options,
            convert: BatchSetStorageResponse::class,
        );
    }

    /**
     * @api
     *
     * Scrape up to 100,000 URLs or crawl a whole site in one request, with every Scrape Anything format. Get a webhook when it's done.
     *
     * Pass `storage` to send results to S3 for this batch only. It overrides the organization default set with `PUT /batch/storage`. If S3 refuses the test write, submission returns 400. Omit `storage` to use the default, if configured.
     *
     * Pass `webhook` to get notified, or track progress with `GET /batch/{batch_id}`. URLs and credits are checked after the batch is accepted, so a batch that fails those checks ends as `failed` with a `failure` code.
     *
     * @param array{
     *   input: InputShape,
     *   policies?: list<string>,
     *   storage?: Storage|StorageShape,
     *   tags?: list<string>,
     *   webhook?: Webhook|WebhookShape,
     *   idempotencyKey?: string,
     * }|BatchSubmitParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BatchSubmitResponse>
     *
     * @throws APIException
     */
    public function submit(
        array|BatchSubmitParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = BatchSubmitParams::parseRequest(
            $params,
            $requestOptions,
        );
        $header_params = ['idempotencyKey' => 'Idempotency-Key'];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'batch/submit',
            headers: Util::array_transform_keys(
                array_intersect_key($parsed, array_flip(array_keys($header_params))),
                $header_params,
            ),
            body: (object) array_diff_key(
                $parsed,
                array_flip(array_keys($header_params))
            ),
            options: $options,
            convert: BatchSubmitResponse::class,
        );
    }
}
