<?php

declare(strict_types=1);

namespace ContextDev\ServiceContracts;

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
use ContextDev\Core\Exceptions\APIException;
use ContextDev\RequestOptions;

/**
 * @phpstan-import-type TagsShape from \ContextDev\Batch\BatchListParams\Tags
 * @phpstan-import-type InputShape from \ContextDev\Batch\BatchSubmitParams\Input
 * @phpstan-import-type StorageShape from \ContextDev\Batch\Storage
 * @phpstan-import-type WebhookShape from \ContextDev\Batch\BatchSubmitParams\Webhook
 * @phpstan-import-type RequestOpts from \ContextDev\RequestOptions
 */
interface BatchContract
{
    /**
     * @api
     *
     * @param string $batchID ID of the batch
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $batchID,
        RequestOptions|array|null $requestOptions = null
    ): BatchGetResponse;

    /**
     * @api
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
    ): BatchListResponse;

    /**
     * @api
     *
     * @param string $batchID ID of the batch
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $batchID,
        RequestOptions|array|null $requestOptions = null
    ): BatchDeleteResponse;

    /**
     * @api
     *
     * @param string $batchID ID of the batch
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function cancel(
        string $batchID,
        RequestOptions|array|null $requestOptions = null
    ): BatchCancelResponse;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function clearStorage(
        RequestOptions|array|null $requestOptions = null
    ): BatchClearStorageResponse;

    /**
     * @api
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
    ): BatchGetResultsResponse;

    /**
     * @api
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
    ): BatchSetStorageResponse;

    /**
     * @api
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
    ): BatchSubmitResponse;
}
