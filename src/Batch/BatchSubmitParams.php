<?php

declare(strict_types=1);

namespace ContextDev\Batch;

use ContextDev\Batch\BatchSubmitParams\Input;
use ContextDev\Batch\BatchSubmitParams\Input\Crawl;
use ContextDev\Batch\BatchSubmitParams\Input\Scrape;
use ContextDev\Batch\BatchSubmitParams\Webhook;
use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Concerns\SdkParams;
use ContextDev\Core\Contracts\BaseModel;

/**
 * Scrape up to 100,000 URLs or crawl a whole site in one request, with every Scrape Anything format. Get a webhook when it's done.
 *
 * Pass `storage` to send results to S3 for this batch only. It overrides the organization default set with `PUT /batch/storage`. If S3 refuses the test write, submission returns 400. Omit `storage` to use the default, if configured.
 *
 * Pass `webhook` to get notified, or track progress with `GET /batch/{batch_id}`. URLs and credits are checked after the batch is accepted, so a batch that fails those checks ends as `failed` with a `failure` code.
 *
 * @see ContextDev\Services\BatchService::submit()
 *
 * @phpstan-import-type InputVariants from \ContextDev\Batch\BatchSubmitParams\Input
 * @phpstan-import-type InputShape from \ContextDev\Batch\BatchSubmitParams\Input
 * @phpstan-import-type StorageShape from \ContextDev\Batch\Storage
 * @phpstan-import-type WebhookShape from \ContextDev\Batch\BatchSubmitParams\Webhook
 *
 * @phpstan-type BatchSubmitParamsShape = array{
 *   input: InputShape,
 *   policies?: list<string>|null,
 *   storage?: null|Storage|StorageShape,
 *   tags?: list<string>|null,
 *   webhook?: null|Webhook|WebhookShape,
 *   idempotencyKey?: string|null,
 * }
 */
final class BatchSubmitParams implements BaseModel
{
    /** @use SdkModel<BatchSubmitParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * What to scrape: a list of URLs (`scrape`) or a site crawl (`crawl`).
     *
     * @var InputVariants $input
     */
    #[Required(union: Input::class)]
    public Scrape|Crawl $input;

    /**
     * IDs of access policies to apply to every page. A URL must pass all of them. Access policies must be enabled for your organization.
     *
     * @var list<string>|null $policies
     */
    #[Optional(list: 'string')]
    public ?array $policies;

    /**
     * Amazon S3 destination for batch results. Allow the Context.dev delivery role to use `s3:PutObject` on the prefix only when `aws:PrincipalTag/organization_id` equals your Context.dev organization ID. Results remain available from `GET /batch/{batch_id}/results` even if an upload fails.
     */
    #[Optional]
    public ?Storage $storage;

    /**
     * Tags to store on the batch. Filter `GET /batch/list` by them later.
     *
     * @var list<string>|null $tags
     */
    #[Optional(list: 'string')]
    public ?array $tags;

    /**
     * Webhook to notify when the batch finishes. Pass `retry: {}` for automatic retries, or omit `retry` for a single attempt.
     */
    #[Optional]
    public ?Webhook $webhook;

    /**
     * Unique key for this submission. Retrying with the same key and body returns the original batch instead of a new one.
     */
    #[Optional]
    public ?string $idempotencyKey;

    /**
     * `new BatchSubmitParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BatchSubmitParams::with(input: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BatchSubmitParams)->withInput(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param InputShape $input
     * @param list<string>|null $policies
     * @param Storage|StorageShape|null $storage
     * @param list<string>|null $tags
     * @param Webhook|WebhookShape|null $webhook
     */
    public static function with(
        Scrape|array|Crawl $input,
        ?array $policies = null,
        Storage|array|null $storage = null,
        ?array $tags = null,
        Webhook|array|null $webhook = null,
        ?string $idempotencyKey = null,
    ): self {
        $self = new self;

        $self['input'] = $input;

        null !== $policies && $self['policies'] = $policies;
        null !== $storage && $self['storage'] = $storage;
        null !== $tags && $self['tags'] = $tags;
        null !== $webhook && $self['webhook'] = $webhook;
        null !== $idempotencyKey && $self['idempotencyKey'] = $idempotencyKey;

        return $self;
    }

    /**
     * What to scrape: a list of URLs (`scrape`) or a site crawl (`crawl`).
     *
     * @param InputShape $input
     */
    public function withInput(Scrape|array|Crawl $input): self
    {
        $self = clone $this;
        $self['input'] = $input;

        return $self;
    }

    /**
     * IDs of access policies to apply to every page. A URL must pass all of them. Access policies must be enabled for your organization.
     *
     * @param list<string> $policies
     */
    public function withPolicies(array $policies): self
    {
        $self = clone $this;
        $self['policies'] = $policies;

        return $self;
    }

    /**
     * Amazon S3 destination for batch results. Allow the Context.dev delivery role to use `s3:PutObject` on the prefix only when `aws:PrincipalTag/organization_id` equals your Context.dev organization ID. Results remain available from `GET /batch/{batch_id}/results` even if an upload fails.
     *
     * @param Storage|StorageShape $storage
     */
    public function withStorage(Storage|array $storage): self
    {
        $self = clone $this;
        $self['storage'] = $storage;

        return $self;
    }

    /**
     * Tags to store on the batch. Filter `GET /batch/list` by them later.
     *
     * @param list<string> $tags
     */
    public function withTags(array $tags): self
    {
        $self = clone $this;
        $self['tags'] = $tags;

        return $self;
    }

    /**
     * Webhook to notify when the batch finishes. Pass `retry: {}` for automatic retries, or omit `retry` for a single attempt.
     *
     * @param Webhook|WebhookShape $webhook
     */
    public function withWebhook(Webhook|array $webhook): self
    {
        $self = clone $this;
        $self['webhook'] = $webhook;

        return $self;
    }

    /**
     * Unique key for this submission. Retrying with the same key and body returns the original batch instead of a new one.
     */
    public function withIdempotencyKey(string $idempotencyKey): self
    {
        $self = clone $this;
        $self['idempotencyKey'] = $idempotencyKey;

        return $self;
    }
}
