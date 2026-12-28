<?php

declare(strict_types=1);

namespace ContextDev\Services;

use ContextDev\Client;
use ContextDev\Core\Exceptions\APIException;
use ContextDev\Core\Util;
use ContextDev\RequestOptions;
use ContextDev\ServiceContracts\WebContract;
use ContextDev\Web\WebAnswersParams\Controls;
use ContextDev\Web\WebAnswersParams\Mode;
use ContextDev\Web\WebAnswersParams\TimeoutOpts;
use ContextDev\Web\WebAnswersParams\Zdr;
use ContextDev\Web\WebAnswersResponse;
use ContextDev\Web\WebExtractCompetitorsResponse;
use ContextDev\Web\WebExtractStyleguideParams\ColorScheme;
use ContextDev\Web\WebExtractStyleguideResponse;
use ContextDev\Web\WebMapURLsParams\CustomProxy;
use ContextDev\Web\WebMapURLsResponse;
use ContextDev\Web\WebScrapeParams\ChangesParams;
use ContextDev\Web\WebScrapeParams\Formats;
use ContextDev\Web\WebScrapeParams\HighlightsParams;
use ContextDev\Web\WebScrapeParams\ImageParams;
use ContextDev\Web\WebScrapeParams\JsonParams;
use ContextDev\Web\WebScrapeParams\MarkdownParams;
use ContextDev\Web\WebScrapeParams\NetworkParams;
use ContextDev\Web\WebScrapeParams\ParseParams\UnionMember0;
use ContextDev\Web\WebScrapeParams\ParseParams\UnionMember1;
use ContextDev\Web\WebScrapeParams\ProductParams;
use ContextDev\Web\WebScrapeParams\ScreenshotParams;
use ContextDev\Web\WebScrapeParams\SharedParams;
use ContextDev\Web\WebScrapeParams\Swarm;
use ContextDev\Web\WebScrapeResponse;
use ContextDev\Web\WebScreenshotParams\Country;
use ContextDev\Web\WebScreenshotParams\FullScreenshot;
use ContextDev\Web\WebScreenshotParams\Page;
use ContextDev\Web\WebScreenshotParams\Viewport;
use ContextDev\Web\WebScreenshotResponse;
use ContextDev\Web\WebSearchParams\Freshness;
use ContextDev\Web\WebSearchParams\HighlightsOptions;
use ContextDev\Web\WebSearchParams\MarkdownOptions;
use ContextDev\Web\WebSearchResponse;
use ContextDev\Web\WebWebCrawlMdParams\Pdf;
use ContextDev\Web\WebWebCrawlMdParams\SourcePreference;
use ContextDev\Web\WebWebCrawlMdResponse;

/**
 * @phpstan-import-type ControlsShape from \ContextDev\Web\WebAnswersParams\Controls
 * @phpstan-import-type TimeoutOptsShape from \ContextDev\Web\WebAnswersParams\TimeoutOpts
 * @phpstan-import-type TimeoutOptsShape from \ContextDev\Web\WebExtractCompetitorsParams\TimeoutOpts as TimeoutOptsShape1
 * @phpstan-import-type TimeoutOptsShape from \ContextDev\Web\WebExtractStyleguideParams\TimeoutOpts as TimeoutOptsShape2
 * @phpstan-import-type CustomProxyShape from \ContextDev\Web\WebMapURLsParams\CustomProxy
 * @phpstan-import-type TimeoutOptsShape from \ContextDev\Web\WebMapURLsParams\TimeoutOpts as TimeoutOptsShape3
 * @phpstan-import-type ChangesParamsShape from \ContextDev\Web\WebScrapeParams\ChangesParams
 * @phpstan-import-type FormatsShape from \ContextDev\Web\WebScrapeParams\Formats
 * @phpstan-import-type HighlightsParamsShape from \ContextDev\Web\WebScrapeParams\HighlightsParams
 * @phpstan-import-type ImageParamsShape from \ContextDev\Web\WebScrapeParams\ImageParams
 * @phpstan-import-type JsonParamsShape from \ContextDev\Web\WebScrapeParams\JsonParams
 * @phpstan-import-type MarkdownParamsShape from \ContextDev\Web\WebScrapeParams\MarkdownParams
 * @phpstan-import-type NetworkParamsShape from \ContextDev\Web\WebScrapeParams\NetworkParams
 * @phpstan-import-type ParseParamsShape from \ContextDev\Web\WebScrapeParams\ParseParams
 * @phpstan-import-type ProductParamsShape from \ContextDev\Web\WebScrapeParams\ProductParams
 * @phpstan-import-type ScreenshotParamsShape from \ContextDev\Web\WebScrapeParams\ScreenshotParams
 * @phpstan-import-type SharedParamsShape from \ContextDev\Web\WebScrapeParams\SharedParams
 * @phpstan-import-type SwarmShape from \ContextDev\Web\WebScrapeParams\Swarm
 * @phpstan-import-type TimeoutOptsShape from \ContextDev\Web\WebScrapeParams\TimeoutOpts as TimeoutOptsShape4
 * @phpstan-import-type TimeoutOptsShape from \ContextDev\Web\WebScreenshotParams\TimeoutOpts as TimeoutOptsShape5
 * @phpstan-import-type ViewportShape from \ContextDev\Web\WebScreenshotParams\Viewport
 * @phpstan-import-type HighlightsOptionsShape from \ContextDev\Web\WebSearchParams\HighlightsOptions
 * @phpstan-import-type LanguagesShape from \ContextDev\Web\WebSearchParams\Languages
 * @phpstan-import-type MarkdownOptionsShape from \ContextDev\Web\WebSearchParams\MarkdownOptions
 * @phpstan-import-type TimeoutOptsShape from \ContextDev\Web\WebSearchParams\TimeoutOpts as TimeoutOptsShape6
 * @phpstan-import-type CustomProxyShape from \ContextDev\Web\WebWebCrawlMdParams\CustomProxy as CustomProxyShape1
 * @phpstan-import-type IncludeFramesShape from \ContextDev\Web\WebWebCrawlMdParams\IncludeFrames
 * @phpstan-import-type PdfShape from \ContextDev\Web\WebWebCrawlMdParams\Pdf
 * @phpstan-import-type TimeoutOptsShape from \ContextDev\Web\WebWebCrawlMdParams\TimeoutOpts as TimeoutOptsShape7
 * @phpstan-import-type RequestOpts from \ContextDev\RequestOptions
 */
final class WebService implements WebContract
{
    /**
     * @api
     */
    public WebRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new WebRawService($client);
    }

    /**
     * @api
     *
     * Ask anything and get a researched answer in the exact JSON shape you want, with sources. Draws on the live web, 1 billion people, and 100 million companies.
     *
     * @param string $task What to research, in plain language, up to 2000 characters. Add domains or URLs to focus the research.
     * @param Controls|ControlsShape $controls choose which sites the research can use
     * @param array<string,mixed> $jsonFormat Example of the answer you want back, not a JSON Schema. Values that can't be found come back as `null`. Up to 8 levels deep, 500 values, and 16,000 characters. Defaults to `{ "result": "" }`.
     * @param Mode|value-of<Mode> $mode `fast` (10 credits) answers quickly, in up to 30 seconds. `ultra` (100 credits, the default) reads more sources for deeper research, in up to 50 seconds.
     * @param list<string> $policies IDs of access policies to apply. A URL must pass all of them. Access policies must be enabled for your organization.
     * @param list<string> $tags Labels for this request. Filter usage and logs by them in the dashboard or with `GET /org/logs`.
     * @param TimeoutOpts|TimeoutOptsShape $timeoutOpts how long to wait, and what to return when time runs out
     * @param Zdr|value-of<Zdr> $zdr `enabled` turns on zero data retention. Returns 403 `ZDR_NOT_ENABLED` unless your organization has ZDR.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function answers(
        string $task,
        Controls|array|null $controls = null,
        ?array $jsonFormat = null,
        Mode|string|null $mode = null,
        ?array $policies = null,
        ?array $tags = null,
        TimeoutOpts|array|null $timeoutOpts = null,
        Zdr|string|null $zdr = null,
        RequestOptions|array|null $requestOptions = null,
    ): WebAnswersResponse {
        $params = Util::removeNulls(
            [
                'task' => $task,
                'controls' => $controls,
                'jsonFormat' => $jsonFormat,
                'mode' => $mode,
                'policies' => $policies,
                'tags' => $tags,
                'timeoutOpts' => $timeoutOpts,
                'zdr' => $zdr,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->answers(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Find a company's direct competitors in one call, each with a confidence level and the search results behind it.
     *
     * @param string $domain Company domain, such as `stripe.com`. Full URLs are reduced to their domain.
     * @param int $numCompetitors exact number of direct competitors to return
     * @param list<string> $tags Comma-separated labels, such as `production,team-alpha`. Filter usage and logs by them.
     * @param \ContextDev\Web\WebExtractCompetitorsParams\TimeoutOpts|TimeoutOptsShape1 $timeoutOpts how long to wait, and what to return when time runs out
     * @param \ContextDev\Web\WebExtractCompetitorsParams\Zdr|value-of<\ContextDev\Web\WebExtractCompetitorsParams\Zdr> $zdr `enabled` turns on zero data retention. Returns 403 `ZDR_NOT_ENABLED` unless your organization has ZDR.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function extractCompetitors(
        string $domain,
        int $numCompetitors = 5,
        ?array $tags = null,
        \ContextDev\Web\WebExtractCompetitorsParams\TimeoutOpts|array|null $timeoutOpts = null,
        \ContextDev\Web\WebExtractCompetitorsParams\Zdr|string $zdr = 'disabled',
        RequestOptions|array|null $requestOptions = null,
    ): WebExtractCompetitorsResponse {
        $params = Util::removeNulls(
            [
                'domain' => $domain,
                'numCompetitors' => $numCompetitors,
                'tags' => $tags,
                'timeoutOpts' => $timeoutOpts,
                'zdr' => $zdr,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->extractCompetitors(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @deprecated Use client.brand.lookup() instead.
     *
     * @api
     *
     * Turn any website into a design system: colors, typography, spacing, shadows, buttons, cards, and font files, with ready-to-use CSS.
     *
     * @param ColorScheme|value-of<ColorScheme> $colorScheme Emulate a light or dark color scheme. Each scheme is cached separately.
     * @param string $directURL Exact page URL to analyze. Provide either `domain` or `directUrl`, not both.
     * @param string $domain Domain to analyze, such as `stripe.com`. Provide either `domain` or `directUrl`, not both.
     * @param int|null $maxAgeMs Maximum age of a cached result, in milliseconds. `0` always fetches fresh. Defaults to 90 days, capped at 1 year.
     * @param list<string> $policies Comma-separated IDs of access policies to apply. A URL must pass all of them. Access policies must be enabled for your organization.
     * @param list<string> $tags Comma-separated labels, such as `production,team-alpha`. Filter usage and logs by them.
     * @param \ContextDev\Web\WebExtractStyleguideParams\TimeoutOpts|TimeoutOptsShape2 $timeoutOpts how long to wait, and what to return when time runs out
     * @param \ContextDev\Web\WebExtractStyleguideParams\Zdr|value-of<\ContextDev\Web\WebExtractStyleguideParams\Zdr> $zdr `enabled` keeps this request out of logs and traces, and its content out of usage logs. Brand data and hosted assets may still be stored. Needs ZDR on your organization, or returns 403 `ZDR_NOT_ENABLED`.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function extractStyleguide(
        ColorScheme|string|null $colorScheme = null,
        ?string $directURL = null,
        ?string $domain = null,
        ?int $maxAgeMs = 7776000000,
        ?array $policies = null,
        ?array $tags = null,
        \ContextDev\Web\WebExtractStyleguideParams\TimeoutOpts|array|null $timeoutOpts = null,
        \ContextDev\Web\WebExtractStyleguideParams\Zdr|string|null $zdr = null,
        RequestOptions|array|null $requestOptions = null,
    ): WebExtractStyleguideResponse {
        $params = Util::removeNulls(
            [
                'colorScheme' => $colorScheme,
                'directURL' => $directURL,
                'domain' => $domain,
                'maxAgeMs' => $maxAgeMs,
                'policies' => $policies,
                'tags' => $tags,
                'timeoutOpts' => $timeoutOpts,
                'zdr' => $zdr,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->extractStyleguide(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Map up to 100,000 URLs on a site in one call, with titles, descriptions, keywords, and language. Filter by regex or rank by topic.
     *
     * Newly discovered URLs can lack metadata.
     *
     * @param string $domain Domain to map, such as `stripe.com`.
     * @param CustomProxy|CustomProxyShape $customProxy Your own HTTP proxy. The site is fetched only through it, uncached.
     * @param string $excludeURLRegex leave out URLs matching this regex, even when they match `urlRegex`
     * @param array<string,string> $headers HTTP headers to send to the site. Credentials such as `Cookie` or `Authorization` skip the cache.
     * @param bool $includeSubdomains include URLs on subdomains
     * @param int|null $maxAgeMs Maximum age of a cached result, in milliseconds. `0` always fetches fresh. Defaults to 2 days.
     * @param int $maxLinks maximum number of URLs to return
     * @param list<string> $policies Comma-separated IDs of access policies to apply. A URL must pass all of them. Access policies must be enabled for your organization.
     * @param string $search Topic or phrase to look for. Returns matching URLs, most relevant first. Adds 1 credit.
     * @param string $sitemapURL Use this sitemap instead of discovering one. Must be on the domain or a subdomain.
     * @param list<string> $tags Comma-separated labels, such as `production,team-alpha`. Filter usage and logs by them.
     * @param \ContextDev\Web\WebMapURLsParams\TimeoutOpts|TimeoutOptsShape3 $timeoutOpts how long to wait, and what to return when time runs out
     * @param string $urlRegex Only return URLs matching this regex. Only matches count toward `maxLinks`.
     * @param \ContextDev\Web\WebMapURLsParams\Zdr|value-of<\ContextDev\Web\WebMapURLsParams\Zdr> $zdr `enabled` turns on zero data retention. Returns 403 `ZDR_NOT_ENABLED` unless your organization has ZDR.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function mapUrls(
        string $domain,
        CustomProxy|array|null $customProxy = null,
        ?string $excludeURLRegex = null,
        ?array $headers = null,
        bool $includeSubdomains = false,
        ?int $maxAgeMs = 172800000,
        int $maxLinks = 10000,
        ?array $policies = null,
        ?string $search = null,
        ?string $sitemapURL = null,
        ?array $tags = null,
        \ContextDev\Web\WebMapURLsParams\TimeoutOpts|array|null $timeoutOpts = null,
        ?string $urlRegex = null,
        \ContextDev\Web\WebMapURLsParams\Zdr|string $zdr = 'disabled',
        RequestOptions|array|null $requestOptions = null,
    ): WebMapURLsResponse {
        $params = Util::removeNulls(
            [
                'domain' => $domain,
                'customProxy' => $customProxy,
                'excludeURLRegex' => $excludeURLRegex,
                'headers' => $headers,
                'includeSubdomains' => $includeSubdomains,
                'maxAgeMs' => $maxAgeMs,
                'maxLinks' => $maxLinks,
                'policies' => $policies,
                'search' => $search,
                'sitemapURL' => $sitemapURL,
                'tags' => $tags,
                'timeoutOpts' => $timeoutOpts,
                'urlRegex' => $urlRegex,
                'zdr' => $zdr,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->mapUrls(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Get HTML, Markdown, screenshots, images, bytes, and structured fields in one request. PDFs, DOCX, Excel, and 40+ other file types supported.
     *
     * Basic HTML and Markdown scrapes work without an API key, with rate limits.
     *
     * If a browser action fails or is skipped, the server still returns and bills for any requested `formats.html` or `formats.screenshot` capture it can deliver. Normal burst pricing applies. Check `isPartial` and `actionsApplied` to confirm what ran. Omit both formats to avoid receiving and paying for a partial capture.
     *
     * @param string $url public HTTP or HTTPS URL to scrape
     * @param bool $allowPartialFormats When keyless, return requested Markdown, HTML or custom parse results and report a per-output error for screenshots, images, bytes, JSON, highlights or product data. Requires at least one supported output. Other restrictions and authenticated requests are unchanged.
     * @param ChangesParams|ChangesParamsShape $changesParams Options for the `changes` output. Use with `formats.changes: true`.
     * @param Formats|FormatsShape $formats Outputs to return. Turn on as many as you need in one request. Defaults to Markdown (`{ "markdown": true }`).
     * @param HighlightsParams|HighlightsParamsShape $highlightsParams Query for the `highlights` output. Required with `formats.highlights: true`.
     * @param ImageParams|ImageParamsShape $imageParams Options for the `images` output. Use with `formats.images: true`.
     * @param JsonParams|JsonParamsShape $jsonParams Schema and instructions for the `json` output. Required with `formats.json: true`.
     * @param MarkdownParams|MarkdownParamsShape $markdownParams Options for the `markdown` output. Use with `formats.markdown: true`.
     * @param int $maxAgeMs Maximum age of a cached result, in milliseconds. `0` always fetches fresh. Defaults to 3 days.
     * @param NetworkParams|NetworkParamsShape $networkParams URL patterns for the `network` output. Required with `formats.network: true`.
     * @param ParseParamsShape $parseParams Your own CSS rules or a prebuilt parser, for the `parsed` output. Required with `formats.parse: true`.
     * @param list<string> $policies IDs of access policies to apply. A URL must pass all of them. Access policies must be enabled for your organization.
     * @param ProductParams|ProductParamsShape $productParams Options for the `product` output. Use with `formats.product: true`.
     * @param ScreenshotParams|ScreenshotParamsShape $screenshotParams Options for the `screenshot` output. Use with `formats.screenshot: true`.
     * @param SharedParams|SharedParamsShape $sharedParams browser and content settings for every output
     * @param Swarm|SwarmShape $swarm Reuse equivalent successful public scrapes at no additional charge for up to 24 hours, subject to maxAgeMs. Requires authentication. Unavailable with ZDR, credentials, custom proxies, actions, network capture or change detection.
     * @param list<string> $tags Labels for this request. Filter usage and logs by them in the dashboard or with `GET /org/logs`.
     * @param \ContextDev\Web\WebScrapeParams\TimeoutOpts|TimeoutOptsShape4 $timeoutOpts how long to wait, and what to return when time runs out
     * @param \ContextDev\Web\WebScrapeParams\Zdr|value-of<\ContextDev\Web\WebScrapeParams\Zdr> $zdr `enabled` turns on zero data retention. Returns 403 `ZDR_NOT_ENABLED` unless your organization has ZDR.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function scrape(
        string $url,
        bool $allowPartialFormats = false,
        ChangesParams|array|null $changesParams = null,
        Formats|array $formats = ['markdown' => true],
        HighlightsParams|array|null $highlightsParams = null,
        ImageParams|array|null $imageParams = null,
        JsonParams|array|null $jsonParams = null,
        MarkdownParams|array|null $markdownParams = null,
        int $maxAgeMs = 259200000,
        NetworkParams|array|null $networkParams = null,
        UnionMember0|array|UnionMember1|null $parseParams = null,
        ?array $policies = null,
        ProductParams|array|null $productParams = null,
        ScreenshotParams|array|null $screenshotParams = null,
        SharedParams|array|null $sharedParams = null,
        Swarm|array|null $swarm = null,
        ?array $tags = null,
        \ContextDev\Web\WebScrapeParams\TimeoutOpts|array|null $timeoutOpts = null,
        \ContextDev\Web\WebScrapeParams\Zdr|string $zdr = 'disabled',
        RequestOptions|array|null $requestOptions = null,
    ): WebScrapeResponse {
        $params = Util::removeNulls(
            [
                'url' => $url,
                'allowPartialFormats' => $allowPartialFormats,
                'changesParams' => $changesParams,
                'formats' => $formats,
                'highlightsParams' => $highlightsParams,
                'imageParams' => $imageParams,
                'jsonParams' => $jsonParams,
                'markdownParams' => $markdownParams,
                'maxAgeMs' => $maxAgeMs,
                'networkParams' => $networkParams,
                'parseParams' => $parseParams,
                'policies' => $policies,
                'productParams' => $productParams,
                'screenshotParams' => $screenshotParams,
                'sharedParams' => $sharedParams,
                'swarm' => $swarm,
                'tags' => $tags,
                'timeoutOpts' => $timeoutOpts,
                'zdr' => $zdr,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->scrape(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Screenshot any website: its home page, a page type such as pricing, or an exact URL. Capture the viewport, a slice, or the full page.
     *
     * @param bool $clearPopups dismiss cookie banners and close other popups and overlays before capture
     * @param \ContextDev\Web\WebScreenshotParams\ColorScheme|value-of<\ContextDev\Web\WebScreenshotParams\ColorScheme> $colorScheme view the page in light or dark mode
     * @param Country|value-of<Country> $country country to fetch from, as an ISO 3166-1 alpha-2 code
     * @param string $directURL Exact URL to capture, such as `https://example.com/pricing`. Provide either `domain` or `directUrl`, not both.
     * @param string $domain Domain to capture, such as `stripe.com`. Provide either `domain` or `directUrl`, not both.
     * @param FullScreenshot|value-of<FullScreenshot> $fullScreenshot capture the full scrollable page instead of only the viewport
     * @param bool $handleCookiePopup dismiss cookie consent banners before capture
     * @param array<string,string> $headers HTTP headers to send to the target origin, such as `headers[Authorization]=Bearer token`. Requests with headers skip the cache and return the image as a data URL.
     * @param int|null $maxAgeMs Maximum age of a cached result, in milliseconds. `0` always fetches fresh. Defaults to 1 day.
     * @param Page|value-of<Page> $page Capture this type of page instead of the home page. Context.dev finds it among the domain's links, in 30 languages. Only with `domain`.
     * @param int|null $scrollOffset Return the viewport-sized slice of the full page that starts this many pixels from the top. Step by the viewport height, such as `0`, `1080`, `2160`, to walk a long page. The last slice can be shorter. Overrides `fullScreenshot`.
     * @param list<string> $tags Comma-separated labels, such as `production,team-alpha`. Filter usage and logs by them.
     * @param \ContextDev\Web\WebScreenshotParams\TimeoutOpts|TimeoutOptsShape5 $timeoutOpts how long to wait, and what to return when time runs out
     * @param Viewport|ViewportShape $viewport browser viewport size in pixels
     * @param int|null $waitForMs Time to wait after the page loads before capturing, in milliseconds. `0` waits 500 ms. `timeoutOpts.milliseconds` must be at least 10000 ms longer, or the request fails with `TIMEOUT_TOO_SHORT_FOR_WAIT`.
     * @param \ContextDev\Web\WebScreenshotParams\Zdr|value-of<\ContextDev\Web\WebScreenshotParams\Zdr> $zdr `enabled` turns on zero data retention. Returns 403 `ZDR_NOT_ENABLED` unless your organization has ZDR.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function screenshot(
        bool $clearPopups = false,
        \ContextDev\Web\WebScreenshotParams\ColorScheme|string|null $colorScheme = null,
        Country|string|null $country = null,
        ?string $directURL = null,
        ?string $domain = null,
        FullScreenshot|string|null $fullScreenshot = null,
        bool $handleCookiePopup = false,
        ?array $headers = null,
        ?int $maxAgeMs = 86400000,
        Page|string|null $page = null,
        ?int $scrollOffset = null,
        ?array $tags = null,
        \ContextDev\Web\WebScreenshotParams\TimeoutOpts|array|null $timeoutOpts = null,
        Viewport|array $viewport = ['width' => 1920, 'height' => 1080],
        ?int $waitForMs = 3000,
        \ContextDev\Web\WebScreenshotParams\Zdr|string $zdr = 'disabled',
        RequestOptions|array|null $requestOptions = null,
    ): WebScreenshotResponse {
        $params = Util::removeNulls(
            [
                'clearPopups' => $clearPopups,
                'colorScheme' => $colorScheme,
                'country' => $country,
                'directURL' => $directURL,
                'domain' => $domain,
                'fullScreenshot' => $fullScreenshot,
                'handleCookiePopup' => $handleCookiePopup,
                'headers' => $headers,
                'maxAgeMs' => $maxAgeMs,
                'page' => $page,
                'scrollOffset' => $scrollOffset,
                'tags' => $tags,
                'timeoutOpts' => $timeoutOpts,
                'viewport' => $viewport,
                'waitForMs' => $waitForMs,
                'zdr' => $zdr,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->screenshot(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @deprecated Use client.search() instead.
     *
     * @api
     *
     * Search the entire internet and get ranked results, with full-page Markdown or just the passages that match your query. Filter by domain, freshness, country, and language.
     *
     * Basic searches work without an API key, with rate limits. Markdown and highlights need an API key.
     *
     * @param string $query Search query. Accepts natural language and search operators such as `site:`, `-site:`, `inurl:`, `intitle:`, quoted phrases, and `OR`.
     * @param \ContextDev\Web\WebSearchParams\Country|value-of<\ContextDev\Web\WebSearchParams\Country> $country localize results to this country, as an ISO 3166-1 alpha-2 code such as `us` or `de`
     * @param int|null $descriptionMaxCharacters maximum length of each result's `description`, in characters
     * @param list<string> $excludeDomains Leave out results from these domains, such as `pinterest.com`.
     * @param Freshness|value-of<Freshness> $freshness restrict results to content published within this window
     * @param HighlightsOptions|HighlightsOptionsShape|null $highlightsOptions Return the passages of each result that match the top-level `query`. Pages are read with the `markdownOptions` settings.
     * @param list<string> $includeDomains Only return results from these domains, such as `arxiv.org`.
     * @param LanguagesShape $languages languages to return results in, as BCP 47 codes such as `en` or `de`, or `all` for any language
     * @param MarkdownOptions|MarkdownOptionsShape|null $markdownOptions Scrape each result page to Markdown. Set `enabled` to `true` to turn it on.
     * @param int $numResults number of results to return
     * @param list<string> $policies IDs of access policies to apply. A URL must pass all of them. Access policies must be enabled for your organization.
     * @param list<string> $tags Labels for this request. Filter usage and logs by them in the dashboard or with `GET /org/logs`.
     * @param \ContextDev\Web\WebSearchParams\TimeoutOpts|TimeoutOptsShape6 $timeoutOpts how long to wait, and what to return when time runs out
     * @param \ContextDev\Web\WebSearchParams\Zdr|value-of<\ContextDev\Web\WebSearchParams\Zdr> $zdr `enabled` turns on zero data retention. Returns 403 `ZDR_NOT_ENABLED` unless your organization has ZDR.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function search(
        string $query,
        \ContextDev\Web\WebSearchParams\Country|string|null $country = null,
        ?int $descriptionMaxCharacters = null,
        ?array $excludeDomains = null,
        Freshness|string|null $freshness = null,
        HighlightsOptions|array|null $highlightsOptions = null,
        ?array $includeDomains = null,
        \ContextDev\Web\WebSearchParams\Languages\UnionMember0|array|string $languages = 'all',
        MarkdownOptions|array|null $markdownOptions = null,
        int $numResults = 10,
        ?array $policies = null,
        ?array $tags = null,
        \ContextDev\Web\WebSearchParams\TimeoutOpts|array|null $timeoutOpts = null,
        \ContextDev\Web\WebSearchParams\Zdr|string $zdr = 'disabled',
        RequestOptions|array|null $requestOptions = null,
    ): WebSearchResponse {
        $params = Util::removeNulls(
            [
                'query' => $query,
                'country' => $country,
                'descriptionMaxCharacters' => $descriptionMaxCharacters,
                'excludeDomains' => $excludeDomains,
                'freshness' => $freshness,
                'highlightsOptions' => $highlightsOptions,
                'includeDomains' => $includeDomains,
                'languages' => $languages,
                'markdownOptions' => $markdownOptions,
                'numResults' => $numResults,
                'policies' => $policies,
                'tags' => $tags,
                'timeoutOpts' => $timeoutOpts,
                'zdr' => $zdr,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->search(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Give it one URL and get up to 500 pages back as clean Markdown. Control the crawl by depth, path, and subdomain. Need more? Batches crawl up to 100,000.
     *
     * @param string $url start URL, including `http://` or `https://`
     * @param \ContextDev\Web\WebWebCrawlMdParams\Country|value-of<\ContextDev\Web\WebWebCrawlMdParams\Country> $country country to fetch from, as an ISO 3166-1 alpha-2 code
     * @param \ContextDev\Web\WebWebCrawlMdParams\CustomProxy|CustomProxyShape1 $customProxy Your own HTTP proxy. Every page is fetched only through it, uncached. Can't be combined with `country`.
     * @param list<string>|null $excludeSelectors Remove elements matching these CSS selectors. Overrides `includeSelectors`.
     * @param string $excludeURLRegex Skip URLs matching this regex, even when they match `urlRegex`. The start URL is always scraped.
     * @param bool $followSubdomains Follow links to subdomains, such as `docs.example.com` from `example.com`.
     * @param IncludeFramesShape $includeFrames Which iframes to include in each page's Markdown. `auto` includes the ones that hold page content and skips ads and widgets. `true` includes every iframe; `false` includes none.
     * @param bool $includeImages include image references in the Markdown (`html-conversion` only)
     * @param bool $includeLinks keep link URLs in the Markdown (`html-conversion` only)
     * @param list<string>|null $includeSelectors keep only elements matching these CSS selectors
     * @param int|null $maxAgeMs Maximum age of a cached result, in milliseconds. `0` always fetches fresh. Defaults to 1 day.
     * @param int $maxDepth Maximum link depth from the start URL. `0` crawls only the start URL. Omit for no depth limit.
     * @param int $maxPages maximum number of pages to crawl
     * @param Pdf|PdfShape $pdf whether to parse PDFs and which pages to read
     * @param list<string> $policies IDs of access policies to apply. A URL must pass all of them. Access policies must be enabled for your organization.
     * @param bool $settleAnimations let CSS animations and transitions settle before reading each page
     * @param bool $shortenBase64Images shorten inline base64 image data (`html-conversion` only)
     * @param list<SourcePreference|value-of<SourcePreference>> $sourcePreference Where to get the Markdown, in order of preference. `html-conversion` converts the page; `markdown-direct` uses Markdown the site publishes.
     * @param int $stopAfterMs Time budget for the crawl, in milliseconds. When it runs out, you get the pages collected so far.
     * @param list<string> $tags Labels for this request. Filter usage and logs by them in the dashboard or with `GET /org/logs`.
     * @param \ContextDev\Web\WebWebCrawlMdParams\TimeoutOpts|TimeoutOptsShape7 $timeoutOpts how long to wait, and what to return when time runs out
     * @param string $urlRegex only crawl URLs matching this regex
     * @param bool $useMainContentOnly keep only the main content, without navigation, headers, footers, or sidebars
     * @param int|null $waitForMs Time to wait after each page loads, in milliseconds. `timeoutOpts.milliseconds` must be at least 10000 ms longer, or the request fails with `TIMEOUT_TOO_SHORT_FOR_WAIT`.
     * @param \ContextDev\Web\WebWebCrawlMdParams\Zdr|value-of<\ContextDev\Web\WebWebCrawlMdParams\Zdr> $zdr `enabled` turns on zero data retention. Returns 403 `ZDR_NOT_ENABLED` unless your organization has ZDR.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function webCrawlMd(
        string $url,
        \ContextDev\Web\WebWebCrawlMdParams\Country|string|null $country = null,
        \ContextDev\Web\WebWebCrawlMdParams\CustomProxy|array|null $customProxy = null,
        ?array $excludeSelectors = null,
        ?string $excludeURLRegex = null,
        bool $followSubdomains = false,
        bool|\ContextDev\Web\WebWebCrawlMdParams\IncludeFrames\UnionMember1|string $includeFrames = 'auto',
        bool $includeImages = false,
        bool $includeLinks = true,
        ?array $includeSelectors = null,
        ?int $maxAgeMs = 86400000,
        ?int $maxDepth = null,
        int $maxPages = 100,
        Pdf|array $pdf = ['shouldParse' => true, 'ocr' => false],
        ?array $policies = null,
        bool $settleAnimations = false,
        bool $shortenBase64Images = true,
        array $sourcePreference = ['html-conversion', 'markdown-direct'],
        int $stopAfterMs = 80000,
        ?array $tags = null,
        \ContextDev\Web\WebWebCrawlMdParams\TimeoutOpts|array|null $timeoutOpts = null,
        ?string $urlRegex = null,
        bool $useMainContentOnly = false,
        ?int $waitForMs = 3500,
        \ContextDev\Web\WebWebCrawlMdParams\Zdr|string $zdr = 'disabled',
        RequestOptions|array|null $requestOptions = null,
    ): WebWebCrawlMdResponse {
        $params = Util::removeNulls(
            [
                'url' => $url,
                'country' => $country,
                'customProxy' => $customProxy,
                'excludeSelectors' => $excludeSelectors,
                'excludeURLRegex' => $excludeURLRegex,
                'followSubdomains' => $followSubdomains,
                'includeFrames' => $includeFrames,
                'includeImages' => $includeImages,
                'includeLinks' => $includeLinks,
                'includeSelectors' => $includeSelectors,
                'maxAgeMs' => $maxAgeMs,
                'maxDepth' => $maxDepth,
                'maxPages' => $maxPages,
                'pdf' => $pdf,
                'policies' => $policies,
                'settleAnimations' => $settleAnimations,
                'shortenBase64Images' => $shortenBase64Images,
                'sourcePreference' => $sourcePreference,
                'stopAfterMs' => $stopAfterMs,
                'tags' => $tags,
                'timeoutOpts' => $timeoutOpts,
                'urlRegex' => $urlRegex,
                'useMainContentOnly' => $useMainContentOnly,
                'waitForMs' => $waitForMs,
                'zdr' => $zdr,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->webCrawlMd(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
