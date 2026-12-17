<?php

declare(strict_types=1);

namespace ContextDev\Services;

use ContextDev\Client;
use ContextDev\Core\Contracts\BaseResponse;
use ContextDev\Core\Exceptions\APIException;
use ContextDev\Core\FileParam;
use ContextDev\Parse\ParseHandleParams;
use ContextDev\Parse\ParseHandleParams\Extension;
use ContextDev\Parse\ParseHandleParams\Pdf;
use ContextDev\Parse\ParseHandleParams\Zdr;
use ContextDev\Parse\ParseHandleResponse;
use ContextDev\RequestOptions;
use ContextDev\ServiceContracts\ParseRawContract;

/**
 * Turn PDFs, Word, Excel, PowerPoint, and 40+ other file types into clean Markdown.
 *
 * @phpstan-import-type PdfShape from \ContextDev\Parse\ParseHandleParams\Pdf
 * @phpstan-import-type RequestOpts from \ContextDev\RequestOptions
 */
final class ParseRawService implements ParseRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Turn PDFs, Word, Excel, PowerPoint, images, and 40+ other file types into clean Markdown. Set `ocr=true` to read scanned pages and images.
     *
     * Send the raw file bytes as the request body.
     *
     * @param string|FileParam $body Body param
     * @param array{
     *   client?: string,
     *   describeFigures?: bool,
     *   extension?: value-of<Extension>,
     *   forceOcr?: bool,
     *   includeImages?: bool,
     *   includeLinks?: bool,
     *   includeNumberedPages?: bool,
     *   ocr?: bool,
     *   pdf?: Pdf|PdfShape,
     *   shortenBase64Images?: bool,
     *   tags?: list<string>,
     *   useMainContentOnly?: bool,
     *   zdr?: Zdr|value-of<Zdr>,
     * }|ParseHandleParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ParseHandleResponse>
     *
     * @throws APIException
     */
    public function handle(
        string|FileParam $body,
        array|ParseHandleParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ParseHandleParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'parse',
            query: array_diff_key($parsed, array_flip(['body'])),
            headers: ['Content-Type' => 'application/octet-stream'],
            body: $parsed,
            options: $options,
            convert: ParseHandleResponse::class,
        );
    }
}
