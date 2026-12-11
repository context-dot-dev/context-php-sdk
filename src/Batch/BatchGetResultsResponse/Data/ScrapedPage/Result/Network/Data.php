<?php

declare(strict_types=1);

namespace ContextDev\Batch\BatchGetResultsResponse\Data\ScrapedPage\Result\Network;

use ContextDev\Batch\BatchGetResultsResponse\Data\ScrapedPage\Result\Network\Data\Encoding;
use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * @phpstan-type DataShape = array{
 *   body: string,
 *   encoding: Encoding|value-of<Encoding>,
 *   status: int,
 *   url: string,
 *   contentType?: string|null,
 * }
 */
final class Data implements BaseModel
{
    /** @use SdkModel<DataShape> */
    use SdkModel;

    /**
     * Response body after HTTP decompression, as text or base64 per `encoding`.
     */
    #[Required]
    public string $body;

    /**
     * `utf8` for text, JSON, XML, and HTML bodies; `base64` for others.
     *
     * @var value-of<Encoding> $encoding
     */
    #[Required(enum: Encoding::class)]
    public string $encoding;

    /**
     * HTTP status code.
     */
    #[Required]
    public int $status;

    /**
     * URL of the request.
     */
    #[Required]
    public string $url;

    /**
     * `Content-Type` of the response. Absent when the response has none.
     */
    #[Optional]
    public ?string $contentType;

    /**
     * `new Data()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Data::with(body: ..., encoding: ..., status: ..., url: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Data)->withBody(...)->withEncoding(...)->withStatus(...)->withURL(...)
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
     * @param Encoding|value-of<Encoding> $encoding
     */
    public static function with(
        string $body,
        Encoding|string $encoding,
        int $status,
        string $url,
        ?string $contentType = null,
    ): self {
        $self = new self;

        $self['body'] = $body;
        $self['encoding'] = $encoding;
        $self['status'] = $status;
        $self['url'] = $url;

        null !== $contentType && $self['contentType'] = $contentType;

        return $self;
    }

    /**
     * Response body after HTTP decompression, as text or base64 per `encoding`.
     */
    public function withBody(string $body): self
    {
        $self = clone $this;
        $self['body'] = $body;

        return $self;
    }

    /**
     * `utf8` for text, JSON, XML, and HTML bodies; `base64` for others.
     *
     * @param Encoding|value-of<Encoding> $encoding
     */
    public function withEncoding(Encoding|string $encoding): self
    {
        $self = clone $this;
        $self['encoding'] = $encoding;

        return $self;
    }

    /**
     * HTTP status code.
     */
    public function withStatus(int $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    /**
     * URL of the request.
     */
    public function withURL(string $url): self
    {
        $self = clone $this;
        $self['url'] = $url;

        return $self;
    }

    /**
     * `Content-Type` of the response. Absent when the response has none.
     */
    public function withContentType(string $contentType): self
    {
        $self = clone $this;
        $self['contentType'] = $contentType;

        return $self;
    }
}
