<?php

declare(strict_types=1);

namespace ContextDev\Web\WebSearchResponse;

use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;
use ContextDev\Web\WebSearchResponse\Result\Highlights;
use ContextDev\Web\WebSearchResponse\Result\Markdown;
use ContextDev\Web\WebSearchResponse\Result\Relevance;

/**
 * @phpstan-import-type HighlightsShape from \ContextDev\Web\WebSearchResponse\Result\Highlights
 * @phpstan-import-type MarkdownShape from \ContextDev\Web\WebSearchResponse\Result\Markdown
 *
 * @phpstan-type ResultShape = array{
 *   description: string,
 *   highlights: Highlights|HighlightsShape,
 *   markdown: Markdown|MarkdownShape,
 *   publishedAt: \DateTimeInterface|null,
 *   relevance: Relevance|value-of<Relevance>,
 *   title: string,
 *   url: string,
 * }
 */
final class Result implements BaseModel
{
    /** @use SdkModel<ResultShape> */
    use SdkModel;

    /**
     * Snippet from the page. Empty string when no snippet is available.
     */
    #[Required]
    public string $description;

    /**
     * Highlights status and passages for this result.
     */
    #[Required]
    public Highlights $highlights;

    /**
     * Markdown scrape status and content for this result.
     */
    #[Required]
    public Markdown $markdown;

    /**
     * Publish date, in ISO 8601. `null` when unknown.
     */
    #[Required('published_at')]
    public ?\DateTimeInterface $publishedAt;

    /**
     * How relevant the result is to the query.
     *
     * @var value-of<Relevance> $relevance
     */
    #[Required(enum: Relevance::class)]
    public string $relevance;

    /**
     * Page title.
     */
    #[Required]
    public string $title;

    /**
     * Canonical result URL.
     */
    #[Required]
    public string $url;

    /**
     * `new Result()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Result::with(
     *   description: ...,
     *   highlights: ...,
     *   markdown: ...,
     *   publishedAt: ...,
     *   relevance: ...,
     *   title: ...,
     *   url: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Result)
     *   ->withDescription(...)
     *   ->withHighlights(...)
     *   ->withMarkdown(...)
     *   ->withPublishedAt(...)
     *   ->withRelevance(...)
     *   ->withTitle(...)
     *   ->withURL(...)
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
     * @param Highlights|HighlightsShape $highlights
     * @param Markdown|MarkdownShape $markdown
     * @param Relevance|value-of<Relevance> $relevance
     */
    public static function with(
        string $description,
        Highlights|array $highlights,
        Markdown|array $markdown,
        ?\DateTimeInterface $publishedAt,
        Relevance|string $relevance,
        string $title,
        string $url,
    ): self {
        $self = new self;

        $self['description'] = $description;
        $self['highlights'] = $highlights;
        $self['markdown'] = $markdown;
        $self['publishedAt'] = $publishedAt;
        $self['relevance'] = $relevance;
        $self['title'] = $title;
        $self['url'] = $url;

        return $self;
    }

    /**
     * Snippet from the page. Empty string when no snippet is available.
     */
    public function withDescription(string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    /**
     * Highlights status and passages for this result.
     *
     * @param Highlights|HighlightsShape $highlights
     */
    public function withHighlights(Highlights|array $highlights): self
    {
        $self = clone $this;
        $self['highlights'] = $highlights;

        return $self;
    }

    /**
     * Markdown scrape status and content for this result.
     *
     * @param Markdown|MarkdownShape $markdown
     */
    public function withMarkdown(Markdown|array $markdown): self
    {
        $self = clone $this;
        $self['markdown'] = $markdown;

        return $self;
    }

    /**
     * Publish date, in ISO 8601. `null` when unknown.
     */
    public function withPublishedAt(?\DateTimeInterface $publishedAt): self
    {
        $self = clone $this;
        $self['publishedAt'] = $publishedAt;

        return $self;
    }

    /**
     * How relevant the result is to the query.
     *
     * @param Relevance|value-of<Relevance> $relevance
     */
    public function withRelevance(Relevance|string $relevance): self
    {
        $self = clone $this;
        $self['relevance'] = $relevance;

        return $self;
    }

    /**
     * Page title.
     */
    public function withTitle(string $title): self
    {
        $self = clone $this;
        $self['title'] = $title;

        return $self;
    }

    /**
     * Canonical result URL.
     */
    public function withURL(string $url): self
    {
        $self = clone $this;
        $self['url'] = $url;

        return $self;
    }
}
