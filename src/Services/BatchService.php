<?php

declare(strict_types=1);

namespace ContextDev\Services;

use ContextDev\Batch\BatchCancelResponse;
use ContextDev\Batch\BatchClearStorageResponse;
use ContextDev\Batch\BatchDeleteResponse;
use ContextDev\Batch\BatchGetResponse;
use ContextDev\Batch\BatchGetResultsResponse;
use ContextDev\Batch\BatchListParams\SearchType;
use ContextDev\Batch\BatchListParams\Status;
use ContextDev\Batch\BatchListResponse;
use ContextDev\Batch\BatchSetStorageParams\Type;
use ContextDev\Batch\BatchSetStorageResponse;
use ContextDev\Batch\BatchSubmitParams\Input\Crawl;
use ContextDev\Batch\BatchSubmitParams\Input\Scrape;
use ContextDev\Batch\BatchSubmitParams\Webhook;
use ContextDev\Batch\BatchSubmitResponse;
use ContextDev\Batch\Storage;
use ContextDev\Client;
use ContextDev\Core\Exceptions\APIException;
use ContextDev\Core\Util;
use ContextDev\RequestOptions;
use ContextDev\ServiceContracts\BatchContract;

/**
 * Scrape up to 100,000 URLs or crawl a whole site in one request.
 *
 * @phpstan-import-type TagsShape from \ContextDev\Batch\BatchListParams\Tags
 * @phpstan-import-type InputShape from \ContextDev\Batch\BatchSubmitParams\Input
 * @phpstan-import-type StorageShape from \ContextDev\Batch\Storage
 * @phpstan-import-type WebhookShape from \ContextDev\Batch\BatchSubmitParams\Webhook
 * @phpstan-import-type RequestOpts from \ContextDev\RequestOptions
 */
final class BatchService implements BatchContract
{
    /**
     * @api
     */
    public BatchRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new BatchRawService($client);
    }

    /**
     * @api
     *
     * Track a batch as it runs: pages done, credits used, and download links when it finishes. Results are kept for 180 days.
     *
     * @param string $batchID ID of the batch
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $batchID,
        RequestOptions|array|null $requestOptions = null
    ): BatchGetResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($batchID, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * See every batch you've run, newest first. Filter by status or tag, or search by ID, start URL, or domain.
     *
     * @param string $cursor Cursor from the previous page's `next_cursor`. Omit for the first page.
     * @param int $limit maximum number of batches to return per page
     * @param string $q text to search for in batch IDs, start URLs, sitemap domains, and tags
     * @param SearchType|value-of<SearchType> $searchType How `q` matches. `prefix` (default) matches the start of a term, for search as you type. `exact` matches whole terms.
     * @param Status|value-of<Status> $status filter by batch status
     * @param TagsShape $tags Comma-separated tags. Returns batches that have any of them.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function list(
        ?string $cursor = null,
        int $limit = 25,
        ?string $q = null,
        SearchType|string|null $searchType = null,
        Status|string|null $status = null,
        string|array|null $tags = null,
        RequestOptions|array|null $requestOptions = null,
    ): BatchListResponse {
        $params = Util::removeNulls(
            [
                'cursor' => $cursor,
                'limit' => $limit,
                'q' => $q,
                'searchType' => $searchType,
                'status' => $status,
                'tags' => $tags,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Permanently delete a finished batch and its results. Its webhook deliveries can no longer be retried.
     *
     * @param string $batchID ID of the batch
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $batchID,
        RequestOptions|array|null $requestOptions = null
    ): BatchDeleteResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete($batchID, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Stop a batch and get your unused credits back. Pages already in progress finish first.
     *
     * @param string $batchID ID of the batch
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function cancel(
        string $batchID,
        RequestOptions|array|null $requestOptions = null
    ): BatchCancelResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->cancel($batchID, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Remove the organization default. Batches can still specify their own `storage`. This leaves files in S3 and destinations for already prepared batches unchanged. Requires `batches:write`.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function clearStorage(
        RequestOptions|array|null $requestOptions = null
    ): BatchClearStorageResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->clearStorage(requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Read a finished batch's results as JSON, page by page, in the same shape as `POST /web/scrape`. Results are kept for 180 days.
     *
     * @param string $batchID ID of the batch
     * @param string $cursor Cursor from the previous page's `next_cursor`. Omit for the first page.
     * @param int $limit Maximum number of results to return per page. Pages can hold fewer to stay under about 8 MB, so rely on `next_cursor`.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function getResults(
        string $batchID,
        ?string $cursor = null,
        int $limit = 25,
        RequestOptions|array|null $requestOptions = null,
    ): BatchGetResultsResponse {
        $params = Util::removeNulls(['cursor' => $cursor, 'limit' => $limit]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->getResults($batchID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Save or replace the S3 destination for batches in your organization. Context.dev writes `.context-dev-write-check` under the prefix before saving. Batches without an explicit `storage` use this default when prepared. Requires `batches:write`.
     *
     * @param Type|value-of<Type> $type destination service for batch result files
     * @param string $url S3 bucket and optional prefix. Each gzipped NDJSON file is written under the batch ID, for example `s3://my-bucket/context-dev/batch_9f2c8a/part-0.ndjson.gz`.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function setStorage(
        Type|string $type,
        string $url,
        RequestOptions|array|null $requestOptions = null,
    ): BatchSetStorageResponse {
        $params = Util::removeNulls(['type' => $type, 'url' => $url]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->setStorage(params: $params, requestOptions: $requestOptions);

        return $response->parse();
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
     * @param InputShape $input body param: What to scrape: a list of URLs (`scrape`) or a site crawl (`crawl`)
     * @param list<string> $policies Body param: IDs of access policies to apply to every page. A URL must pass all of them. Access policies must be enabled for your organization.
     * @param Storage|StorageShape $storage Body param: Amazon S3 destination for batch results. Allow the Context.dev delivery role to use `s3:PutObject` on the prefix only when `aws:PrincipalTag/organization_id` equals your Context.dev organization ID. Results remain available from `GET /batch/{batch_id}/results` even if an upload fails.
     * @param list<string> $tags Body param: Tags to store on the batch. Filter `GET /batch/list` by them later.
     * @param Webhook|WebhookShape $webhook Body param: Webhook to notify when the batch finishes. Pass `retry: {}` for automatic retries, or omit `retry` for a single attempt.
     * @param string $idempotencyKey Header param: Unique key for this submission. Retrying with the same key and body returns the original batch instead of a new one.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function submit(
        Scrape|array|Crawl $input,
        ?array $policies = null,
        Storage|array|null $storage = null,
        ?array $tags = null,
        Webhook|array|null $webhook = null,
        ?string $idempotencyKey = null,
        RequestOptions|array|null $requestOptions = null,
    ): BatchSubmitResponse {
        $params = Util::removeNulls(
            [
                'input' => $input,
                'policies' => $policies,
                'storage' => $storage,
                'tags' => $tags,
                'webhook' => $webhook,
                'idempotencyKey' => $idempotencyKey,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->submit(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
