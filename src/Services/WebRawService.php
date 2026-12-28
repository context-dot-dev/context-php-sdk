<?php

declare(strict_types=1);

namespace ContextDev\Services;

use ContextDev\Client;
use ContextDev\Core\Contracts\BaseResponse;
use ContextDev\Core\Exceptions\APIException;
use ContextDev\Core\Util;
use ContextDev\RequestOptions;
use ContextDev\ServiceContracts\WebRawContract;
use ContextDev\Web\WebAnswersParams;
use ContextDev\Web\WebAnswersParams\Controls;
use ContextDev\Web\WebAnswersParams\Mode;
use ContextDev\Web\WebAnswersParams\TimeoutOpts;
use ContextDev\Web\WebAnswersParams\Zdr;
use ContextDev\Web\WebAnswersResponse;
use ContextDev\Web\WebExtractCompetitorsParams;
use ContextDev\Web\WebExtractCompetitorsResponse;
use ContextDev\Web\WebExtractStyleguideParams;
use ContextDev\Web\WebExtractStyleguideParams\ColorScheme;
use ContextDev\Web\WebExtractStyleguideResponse;
use ContextDev\Web\WebMapURLsParams;
use ContextDev\Web\WebMapURLsParams\CustomProxy;
use ContextDev\Web\WebMapURLsResponse;
use ContextDev\Web\WebScrapeParams;
use ContextDev\Web\WebScrapeParams\ChangesParams;
use ContextDev\Web\WebScrapeParams\Formats;
use ContextDev\Web\WebScrapeParams\HighlightsParams;
use ContextDev\Web\WebScrapeParams\ImageParams;
use ContextDev\Web\WebScrapeParams\JsonParams;
use ContextDev\Web\WebScrapeParams\MarkdownParams;
use ContextDev\Web\WebScrapeParams\NetworkParams;
use ContextDev\Web\WebScrapeParams\ProductParams;
use ContextDev\Web\WebScrapeParams\ScreenshotParams;
use ContextDev\Web\WebScrapeParams\SharedParams;
use ContextDev\Web\WebScrapeParams\Swarm;
use ContextDev\Web\WebScrapeResponse;
use ContextDev\Web\WebScreenshotParams;
use ContextDev\Web\WebScreenshotParams\Country;
use ContextDev\Web\WebScreenshotParams\FullScreenshot;
use ContextDev\Web\WebScreenshotParams\Page;
use ContextDev\Web\WebScreenshotParams\Viewport;
use ContextDev\Web\WebScreenshotResponse;
use ContextDev\Web\WebSearchParams;
use ContextDev\Web\WebSearchParams\Freshness;
use ContextDev\Web\WebSearchParams\HighlightsOptions;
use ContextDev\Web\WebSearchParams\MarkdownOptions;
use ContextDev\Web\WebSearchResponse;
use ContextDev\Web\WebWebCrawlMdParams;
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
final class WebRawService implements WebRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Ask anything and get a researched answer in the exact JSON shape you want, with sources. Draws on the live web, 1 billion people, and 100 million companies.
     *
     * @param array{
     *   task: string,
     *   controls?: Controls|ControlsShape,
     *   jsonFormat?: array<string,mixed>,
     *   mode?: Mode|value-of<Mode>,
     *   policies?: list<string>,
     *   tags?: list<string>,
     *   timeoutOpts?: TimeoutOpts|TimeoutOptsShape,
     *   zdr?: Zdr|value-of<Zdr>,
     * }|WebAnswersParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<WebAnswersResponse>
     *
     * @throws APIException
     */
    public function answers(
        array|WebAnswersParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = WebAnswersParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'web/answers',
            body: (object) $parsed,
            options: $options,
            convert: WebAnswersResponse::class,
        );
    }

    /**
     * @api
     *
     * Find a company's direct competitors in one call, each with a confidence level and the search results behind it.
     *
     * @param array{
     *   domain: string,
     *   numCompetitors?: int,
     *   tags?: list<string>,
     *   timeoutOpts?: WebExtractCompetitorsParams\TimeoutOpts|TimeoutOptsShape1,
     *   zdr?: WebExtractCompetitorsParams\Zdr|value-of<WebExtractCompetitorsParams\Zdr>,
     * }|WebExtractCompetitorsParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<WebExtractCompetitorsResponse>
     *
     * @throws APIException
     */
    public function extractCompetitors(
        array|WebExtractCompetitorsParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = WebExtractCompetitorsParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'web/competitors',
            query: $parsed,
            options: $options,
            convert: WebExtractCompetitorsResponse::class,
        );
    }

    /**
     * @deprecated Use client.brand.lookup() instead.
     *
     * @api
     *
     * Turn any website into a design system: colors, typography, spacing, shadows, buttons, cards, and font files, with ready-to-use CSS.
     *
     * @param array{
     *   colorScheme?: ColorScheme|value-of<ColorScheme>,
     *   directURL?: string,
     *   domain?: string,
     *   maxAgeMs?: int|null,
     *   policies?: list<string>,
     *   tags?: list<string>,
     *   timeoutOpts?: WebExtractStyleguideParams\TimeoutOpts|TimeoutOptsShape2,
     *   zdr?: WebExtractStyleguideParams\Zdr|value-of<WebExtractStyleguideParams\Zdr>,
     * }|WebExtractStyleguideParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<WebExtractStyleguideResponse>
     *
     * @throws APIException
     */
    public function extractStyleguide(
        array|WebExtractStyleguideParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = WebExtractStyleguideParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'web/styleguide',
            query: Util::array_transform_keys($parsed, ['directURL' => 'directUrl']),
            options: $options,
            convert: WebExtractStyleguideResponse::class,
        );
    }

    /**
     * @api
     *
     * Map up to 100,000 URLs on a site in one call, with titles, descriptions, keywords, and language. Filter by regex or rank by topic.
     *
     * Newly discovered URLs can lack metadata.
     *
     * @param array{
     *   domain: string,
     *   customProxy?: CustomProxy|CustomProxyShape,
     *   excludeURLRegex?: string,
     *   headers?: array<string,string>,
     *   includeSubdomains?: bool,
     *   maxAgeMs?: int|null,
     *   maxLinks?: int,
     *   policies?: list<string>,
     *   search?: string,
     *   sitemapURL?: string,
     *   tags?: list<string>,
     *   timeoutOpts?: WebMapURLsParams\TimeoutOpts|TimeoutOptsShape3,
     *   urlRegex?: string,
     *   zdr?: WebMapURLsParams\Zdr|value-of<WebMapURLsParams\Zdr>,
     * }|WebMapURLsParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<WebMapURLsResponse>
     *
     * @throws APIException
     */
    public function mapUrls(
        array|WebMapURLsParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = WebMapURLsParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'web/urls',
            query: Util::array_transform_keys(
                $parsed,
                ['excludeURLRegex' => 'excludeUrlRegex', 'sitemapURL' => 'sitemapUrl'],
            ),
            options: $options,
            convert: WebMapURLsResponse::class,
        );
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
     * @param array{
     *   url: string,
     *   allowPartialFormats?: bool,
     *   changesParams?: ChangesParams|ChangesParamsShape,
     *   formats?: Formats|FormatsShape,
     *   highlightsParams?: HighlightsParams|HighlightsParamsShape,
     *   imageParams?: ImageParams|ImageParamsShape,
     *   jsonParams?: JsonParams|JsonParamsShape,
     *   markdownParams?: MarkdownParams|MarkdownParamsShape,
     *   maxAgeMs?: int,
     *   networkParams?: NetworkParams|NetworkParamsShape,
     *   parseParams?: ParseParamsShape,
     *   policies?: list<string>,
     *   productParams?: ProductParams|ProductParamsShape,
     *   screenshotParams?: ScreenshotParams|ScreenshotParamsShape,
     *   sharedParams?: SharedParams|SharedParamsShape,
     *   swarm?: Swarm|SwarmShape,
     *   tags?: list<string>,
     *   timeoutOpts?: WebScrapeParams\TimeoutOpts|TimeoutOptsShape4,
     *   zdr?: WebScrapeParams\Zdr|value-of<WebScrapeParams\Zdr>,
     * }|WebScrapeParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<WebScrapeResponse>
     *
     * @throws APIException
     */
    public function scrape(
        array|WebScrapeParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = WebScrapeParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'web/scrape',
            body: (object) $parsed,
            options: $options,
            convert: WebScrapeResponse::class,
        );
    }

    /**
     * @api
     *
     * Screenshot any website: its home page, a page type such as pricing, or an exact URL. Capture the viewport, a slice, or the full page.
     *
     * @param array{
     *   clearPopups?: bool,
     *   colorScheme?: WebScreenshotParams\ColorScheme|value-of<WebScreenshotParams\ColorScheme>,
     *   country?: value-of<Country>,
     *   directURL?: string,
     *   domain?: string,
     *   fullScreenshot?: FullScreenshot|value-of<FullScreenshot>,
     *   handleCookiePopup?: bool,
     *   headers?: array<string,string>,
     *   maxAgeMs?: int|null,
     *   page?: Page|value-of<Page>,
     *   scrollOffset?: int|null,
     *   tags?: list<string>,
     *   timeoutOpts?: WebScreenshotParams\TimeoutOpts|TimeoutOptsShape5,
     *   viewport?: Viewport|ViewportShape,
     *   waitForMs?: int|null,
     *   zdr?: WebScreenshotParams\Zdr|value-of<WebScreenshotParams\Zdr>,
     * }|WebScreenshotParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<WebScreenshotResponse>
     *
     * @throws APIException
     */
    public function screenshot(
        array|WebScreenshotParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = WebScreenshotParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'web/screenshot',
            query: Util::array_transform_keys($parsed, ['directURL' => 'directUrl']),
            options: $options,
            convert: WebScreenshotResponse::class,
        );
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
     * @param array{
     *   query: string,
     *   country?: value-of<WebSearchParams\Country>,
     *   descriptionMaxCharacters?: int|null,
     *   excludeDomains?: list<string>,
     *   freshness?: Freshness|value-of<Freshness>,
     *   highlightsOptions?: HighlightsOptions|HighlightsOptionsShape|null,
     *   includeDomains?: list<string>,
     *   languages?: LanguagesShape,
     *   markdownOptions?: MarkdownOptions|MarkdownOptionsShape|null,
     *   numResults?: int,
     *   policies?: list<string>,
     *   tags?: list<string>,
     *   timeoutOpts?: WebSearchParams\TimeoutOpts|TimeoutOptsShape6,
     *   zdr?: WebSearchParams\Zdr|value-of<WebSearchParams\Zdr>,
     * }|WebSearchParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<WebSearchResponse>
     *
     * @throws APIException
     */
    public function search(
        array|WebSearchParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = WebSearchParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'web/search',
            body: (object) $parsed,
            options: $options,
            convert: WebSearchResponse::class,
        );
    }

    /**
     * @api
     *
     * Give it one URL and get up to 500 pages back as clean Markdown. Control the crawl by depth, path, and subdomain. Need more? Batches crawl up to 100,000.
     *
     * @param array{
     *   url: string,
     *   country?: value-of<WebWebCrawlMdParams\Country>,
     *   customProxy?: WebWebCrawlMdParams\CustomProxy|CustomProxyShape1,
     *   excludeSelectors?: list<string>|null,
     *   excludeURLRegex?: string,
     *   followSubdomains?: bool,
     *   includeFrames?: IncludeFramesShape,
     *   includeImages?: bool,
     *   includeLinks?: bool,
     *   includeSelectors?: list<string>|null,
     *   maxAgeMs?: int|null,
     *   maxDepth?: int,
     *   maxPages?: int,
     *   pdf?: Pdf|PdfShape,
     *   policies?: list<string>,
     *   settleAnimations?: bool,
     *   shortenBase64Images?: bool,
     *   sourcePreference?: list<SourcePreference|value-of<SourcePreference>>,
     *   stopAfterMs?: int,
     *   tags?: list<string>,
     *   timeoutOpts?: WebWebCrawlMdParams\TimeoutOpts|TimeoutOptsShape7,
     *   urlRegex?: string,
     *   useMainContentOnly?: bool,
     *   waitForMs?: int|null,
     *   zdr?: WebWebCrawlMdParams\Zdr|value-of<WebWebCrawlMdParams\Zdr>,
     * }|WebWebCrawlMdParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<WebWebCrawlMdResponse>
     *
     * @throws APIException
     */
    public function webCrawlMd(
        array|WebWebCrawlMdParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = WebWebCrawlMdParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'web/crawl',
            body: (object) $parsed,
            options: $options,
            convert: WebWebCrawlMdResponse::class,
        );
    }
}
