<?php

declare(strict_types=1);

namespace ContextDev;

use ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse;
use ContextDev\ContextDevSearchParams\Index\SearchCompaniesIndex;
use ContextDev\ContextDevSearchParams\Index\SearchNewsIndex;
use ContextDev\ContextDevSearchParams\Index\SearchPeopleIndex;
use ContextDev\ContextDevSearchParams\Index\SearchScholarIndex;
use ContextDev\ContextDevSearchParams\Index\SearchWebIndex;
use ContextDev\ContextDevSearchParams\Swarm;
use ContextDev\ContextDevSearchParams\TimeoutOpts;
use ContextDev\ContextDevSearchParams\Zdr;
use ContextDev\Core\BaseClient;
use ContextDev\Core\Exceptions\APIException;
use ContextDev\Core\Implementation\StreamingHttpClient;
use ContextDev\Core\Util;
use ContextDev\Services\BatchService;
use ContextDev\Services\BrandService;
use ContextDev\Services\BrowserService;
use ContextDev\Services\ContextDevClientRawService;
use ContextDev\Services\ContextDevClientService;
use ContextDev\Services\FeedbackService;
use ContextDev\Services\IndustryService;
use ContextDev\Services\LogsService;
use ContextDev\Services\MonitorsService;
use ContextDev\Services\NewsService;
use ContextDev\Services\ParseService;
use ContextDev\Services\PeopleService;
use ContextDev\Services\ScholarService;
use ContextDev\Services\UtilityService;
use ContextDev\Services\WebhooksService;
use ContextDev\Services\WebService;
use Http\Discovery\Psr17FactoryDiscovery;
use Http\Discovery\Psr18ClientDiscovery;

/**
 * @phpstan-import-type NormalizedRequest from \ContextDev\Core\BaseClient
 * @phpstan-import-type IndexShape from \ContextDev\ContextDevSearchParams\Index
 * @phpstan-import-type SwarmShape from \ContextDev\ContextDevSearchParams\Swarm
 * @phpstan-import-type TimeoutOptsShape from \ContextDev\ContextDevSearchParams\TimeoutOpts
 * @phpstan-import-type RequestOpts from \ContextDev\RequestOptions
 */
class Client extends BaseClient
{
    public string $apiKey;

    /**
     * @api
     */
    public ParseService $parse;

    /**
     * @api
     */
    public WebService $web;

    /**
     * @api
     */
    public BrandService $brand;

    /**
     * @api
     */
    public IndustryService $industry;

    /**
     * @api
     */
    public UtilityService $utility;

    /**
     * @api
     */
    public MonitorsService $monitors;

    /**
     * @api
     */
    public BatchService $batch;

    /**
     * @api
     */
    public WebhooksService $webhooks;

    /**
     * @api
     */
    public PeopleService $people;

    /**
     * @api
     */
    public NewsService $news;

    /**
     * @api
     */
    public ScholarService $scholar;

    /**
     * @api
     */
    public LogsService $logs;

    /**
     * @api
     */
    public BrowserService $browser;

    /**
     * @api
     */
    public FeedbackService $feedback;

    /**
     * @api
     */
    public ContextDevClientRawService $raw;

    /**
     * @api
     */
    private ContextDevClientService $contextDevClientService;

    /**
     * @param RequestOpts|null $requestOptions
     */
    public function __construct(
        ?string $apiKey = null,
        ?string $baseUrl = null,
        RequestOptions|array|null $requestOptions = null,
    ) {
        $this->apiKey = (string) ($apiKey ?? Util::getenv('CONTEXT_DEV_API_KEY'));

        $baseUrl ??= Util::getenv(
            'CONTEXT_DEV_BASE_URL'
        ) ?: 'https://api.context.dev/v1';

        $options = RequestOptions::parse(
            RequestOptions::with(
                uriFactory: Psr17FactoryDiscovery::findUriFactory(),
                streamFactory: Psr17FactoryDiscovery::findStreamFactory(),
                requestFactory: Psr17FactoryDiscovery::findRequestFactory(),
                transporter: Psr18ClientDiscovery::find(),
            ),
            $requestOptions,
        );

        if (is_null($options->streamingTransporter)) {
            assert(!is_null($options->transporter));
            $options->streamingTransporter = new StreamingHttpClient($options->transporter);
        }

        /** @var array<string, string|null> $headers */
        $headers = [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
            'User-Agent' => sprintf('context.dev/PHP %s', VERSION),
            'X-Stainless-Lang' => 'php',
            'X-Stainless-Package-Version' => '2.67.0',
            'X-Stainless-Arch' => Util::machtype(),
            'X-Stainless-OS' => Util::ostype(),
            'X-Stainless-Runtime' => php_sapi_name(),
            'X-Stainless-Runtime-Version' => phpversion(),
        ];

        $customHeadersEnv = Util::getenv('CONTEXT_DEV_CUSTOM_HEADERS');
        if (null !== $customHeadersEnv) {
            foreach (explode("\n", $customHeadersEnv) as $line) {
                $colon = strpos($line, ':');
                if (false !== $colon) {
                    $headers[trim(substr($line, 0, $colon))] = trim(substr($line, $colon + 1));
                }
            }
        }

        parent::__construct(
            headers: $headers,
            baseUrl: $baseUrl,
            options: $options
        );

        $this->parse = new ParseService($this);
        $this->web = new WebService($this);
        $this->brand = new BrandService($this);
        $this->industry = new IndustryService($this);
        $this->utility = new UtilityService($this);
        $this->monitors = new MonitorsService($this);
        $this->batch = new BatchService($this);
        $this->webhooks = new WebhooksService($this);
        $this->people = new PeopleService($this);
        $this->news = new NewsService($this);
        $this->scholar = new ScholarService($this);
        $this->logs = new LogsService($this);
        $this->browser = new BrowserService($this);
        $this->feedback = new FeedbackService($this);
        $this->raw = new ContextDevClientRawService($this);
        $this->contextDevClientService = new ContextDevClientService($this);
    }

    /**
     * @api
     *
     * Search the entire internet for web pages, news articles, research papers, 1 billion people, and 100 million companies.
     *
     * Basic web searches, up to 10 results without highlights, work without an API key, with rate limits.
     *
     * @param string $query What to search for, in plain language. Up to 500 characters, or 5000 in `ultra` mode.
     * @param string $cursor `next_cursor` from the previous page. Keep the same `query`, `index`, and `limit`. Not available on `web`, which returns every result in one page.
     * @param IndexShape $index What to search: `web`, `news`, `scholar`, `people`, or `companies`, each with its own filters. Defaults to `web`.
     * @param int $limit results per page
     * @param list<string> $policies IDs of access policies to apply. A URL must pass all of them. Access policies must be enabled for your organization.
     * @param Swarm|SwarmShape $swarm Return only results not yet claimed by this swarm in the last 24 hours. Requires authentication and is unavailable with zero data retention.
     * @param list<string> $tags Labels for this request. Filter usage and logs by them in the dashboard or with `GET /org/logs`.
     * @param TimeoutOpts|TimeoutOptsShape $timeoutOpts Time limit for the request. It fails with 408 when time runs out.
     * @param Zdr|value-of<Zdr> $zdr `enabled` turns on zero data retention. Returns 403 `ZDR_NOT_ENABLED` unless your organization has ZDR.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function search(
        string $query,
        ?string $cursor = null,
        SearchWebIndex|array|SearchNewsIndex|SearchScholarIndex|SearchPeopleIndex|SearchCompaniesIndex $index = [
            'id' => 'web',
        ],
        int $limit = 10,
        ?array $policies = null,
        Swarm|array|null $swarm = null,
        ?array $tags = null,
        TimeoutOpts|array|null $timeoutOpts = null,
        Zdr|string $zdr = 'disabled',
        RequestOptions|array|null $requestOptions = null,
    ): ContextDevClientServiceSearchResponse {
        return $this->contextDevClientService->search(
            $query,
            $cursor,
            $index,
            $limit,
            $policies,
            $swarm,
            $tags,
            $timeoutOpts,
            $zdr,
            $requestOptions,
        );
    }

    /** @return array<string,string> */
    protected function authHeaders(): array
    {
        return $this->apiKey ? ['Authorization' => "Bearer {$this->apiKey}"] : [];
    }

    /**
     * @internal
     *
     * @param string|list<string> $path
     * @param array<string,mixed> $query
     * @param array<string,string|int|list<string|int>|null> $headers
     * @param RequestOpts|null $opts
     *
     * @return array{NormalizedRequest, RequestOptions}
     */
    protected function buildRequest(
        string $method,
        string|array $path,
        array $query,
        array $headers,
        mixed $body,
        RequestOptions|array|null $opts,
    ): array {
        return parent::buildRequest(
            method: $method,
            path: $path,
            query: $query,
            headers: [...$this->authHeaders(), ...$headers],
            body: $body,
            opts: $opts,
        );
    }
}
