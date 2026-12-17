<?php

declare(strict_types=1);

namespace ContextDev\Services;

use ContextDev\Client;
use ContextDev\Core\Exceptions\APIException;
use ContextDev\Core\FileParam;
use ContextDev\Core\Util;
use ContextDev\Parse\ParseHandleParams\Extension;
use ContextDev\Parse\ParseHandleParams\Pdf;
use ContextDev\Parse\ParseHandleParams\Zdr;
use ContextDev\Parse\ParseHandleResponse;
use ContextDev\RequestOptions;
use ContextDev\ServiceContracts\ParseContract;

/**
 * Turn PDFs, Word, Excel, PowerPoint, and 40+ other file types into clean Markdown.
 *
 * @phpstan-import-type PdfShape from \ContextDev\Parse\ParseHandleParams\Pdf
 * @phpstan-import-type RequestOpts from \ContextDev\RequestOptions
 */
final class ParseService implements ParseContract
{
    /**
     * @api
     */
    public ParseRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new ParseRawService($client);
    }

    /**
     * @api
     *
     * Turn PDFs, Word, Excel, PowerPoint, images, and 40+ other file types into clean Markdown. Set `ocr=true` to read scanned pages and images.
     *
     * Send the raw file bytes as the request body.
     *
     * @param string|FileParam $body Body param
     * @param string $client query param: Client identifier for usage attribution
     * @param bool $describeFigures Query param: Describe charts, diagrams, maps, and pictures in a PDF in words, so figures are searchable. Added after each caption as a `> **[Figure description]**` quote, without exact values. Adds 1 credit per page with a described figure.
     * @param Extension|value-of<Extension> $extension Query param: File type, such as `pdf`, `docx`, `xlsx`, `pptx`, `html`, `csv`, `png`, or `warc.gz`. Send it when `Content-Type` is missing or generic.
     * @param bool $forceOcr Query param: Read every PDF page with OCR, even pages that already have text. Turns on `ocr`. Adds 1 credit per page read.
     * @param bool $includeImages query param: Include image references in the Markdown
     * @param bool $includeLinks query param: Keep link URLs in the Markdown
     * @param bool $includeNumberedPages query param: Start each PDF page with a `<!-- page N -->` marker, where `N` is the original page number
     * @param bool $ocr Query param: Read text in images and scanned PDF pages. Adds 1 credit per page read.
     * @param Pdf|PdfShape $pdf query param: PDF page range as a JSON object, such as `{"start": 2, "end": 5}`
     * @param bool $shortenBase64Images query param: Shorten inline base64 image data
     * @param list<string> $tags Query param: Comma-separated labels, such as `production,team-alpha`. Filter usage and logs by them.
     * @param bool $useMainContentOnly Query param: Keep only the main content, without navigation, headers, footers, or sidebars. Works on HTML-like files.
     * @param Zdr|value-of<Zdr> $zdr Query param: `enabled` turns on zero data retention. Returns 403 `ZDR_NOT_ENABLED` unless your organization has ZDR.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function handle(
        string|FileParam $body,
        ?string $client = null,
        bool $describeFigures = false,
        Extension|string|null $extension = null,
        bool $forceOcr = false,
        bool $includeImages = false,
        bool $includeLinks = true,
        bool $includeNumberedPages = false,
        bool $ocr = false,
        Pdf|array|null $pdf = null,
        bool $shortenBase64Images = true,
        ?array $tags = null,
        bool $useMainContentOnly = false,
        Zdr|string $zdr = 'disabled',
        RequestOptions|array|null $requestOptions = null,
    ): ParseHandleResponse {
        $params = Util::removeNulls(
            [
                'client' => $client,
                'describeFigures' => $describeFigures,
                'extension' => $extension,
                'forceOcr' => $forceOcr,
                'includeImages' => $includeImages,
                'includeLinks' => $includeLinks,
                'includeNumberedPages' => $includeNumberedPages,
                'ocr' => $ocr,
                'pdf' => $pdf,
                'shortenBase64Images' => $shortenBase64Images,
                'tags' => $tags,
                'useMainContentOnly' => $useMainContentOnly,
                'zdr' => $zdr,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->handle($body, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
