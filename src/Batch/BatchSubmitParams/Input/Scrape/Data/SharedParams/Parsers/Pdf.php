<?php

declare(strict_types=1);

namespace ContextDev\Batch\BatchSubmitParams\Input\Scrape\Data\SharedParams\Parsers;

use ContextDev\Batch\BatchSubmitParams\Input\Scrape\Data\SharedParams\Parsers\Pdf\Ocr;
use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * Page range, OCR, and page markers for PDFs.
 *
 * @phpstan-type PdfShape = array{
 *   endPage?: int|null,
 *   includeNumberedPages?: bool|null,
 *   ocr?: null|Ocr|value-of<Ocr>,
 *   startPage?: int|null,
 * }
 */
final class Pdf implements BaseModel
{
    /** @use SdkModel<PdfShape> */
    use SdkModel;

    /**
     * Last page to parse. Defaults to the end of the document.
     */
    #[Optional]
    public ?int $endPage;

    /**
     * Start each PDF page with a `<!-- page N -->` marker, where `N` is the original page number. Skips the cache.
     */
    #[Optional]
    public ?bool $includeNumberedPages;

    /**
     * `auto` reads scanned pages with OCR. Adds 1 credit per page read.
     *
     * @var value-of<Ocr>|null $ocr
     */
    #[Optional(enum: Ocr::class)]
    public ?string $ocr;

    /**
     * First page to parse, starting at 1.
     */
    #[Optional]
    public ?int $startPage;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param Ocr|value-of<Ocr>|null $ocr
     */
    public static function with(
        ?int $endPage = null,
        ?bool $includeNumberedPages = null,
        Ocr|string|null $ocr = null,
        ?int $startPage = null,
    ): self {
        $self = new self;

        null !== $endPage && $self['endPage'] = $endPage;
        null !== $includeNumberedPages && $self['includeNumberedPages'] = $includeNumberedPages;
        null !== $ocr && $self['ocr'] = $ocr;
        null !== $startPage && $self['startPage'] = $startPage;

        return $self;
    }

    /**
     * Last page to parse. Defaults to the end of the document.
     */
    public function withEndPage(int $endPage): self
    {
        $self = clone $this;
        $self['endPage'] = $endPage;

        return $self;
    }

    /**
     * Start each PDF page with a `<!-- page N -->` marker, where `N` is the original page number. Skips the cache.
     */
    public function withIncludeNumberedPages(bool $includeNumberedPages): self
    {
        $self = clone $this;
        $self['includeNumberedPages'] = $includeNumberedPages;

        return $self;
    }

    /**
     * `auto` reads scanned pages with OCR. Adds 1 credit per page read.
     *
     * @param Ocr|value-of<Ocr> $ocr
     */
    public function withOcr(Ocr|string $ocr): self
    {
        $self = clone $this;
        $self['ocr'] = $ocr;

        return $self;
    }

    /**
     * First page to parse, starting at 1.
     */
    public function withStartPage(int $startPage): self
    {
        $self = clone $this;
        $self['startPage'] = $startPage;

        return $self;
    }
}
