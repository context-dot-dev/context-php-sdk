<?php

declare(strict_types=1);

namespace ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity;

use ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity\SearchPaperEntity\FullTextFormat;
use ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity\SearchPaperEntity\Relation;
use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * A research paper, with any details available.
 *
 * @phpstan-type SearchPaperEntityShape = array{
 *   relation: Relation|value-of<Relation>,
 *   title: string,
 *   type: 'paper',
 *   id?: string|null,
 *   fullTextFormat?: null|FullTextFormat|value-of<FullTextFormat>,
 *   fullTextURL?: string|null,
 *   publishedAt?: \DateTimeInterface|null,
 *   snippet?: string|null,
 *   url?: string|null,
 * }
 */
final class SearchPaperEntity implements BaseModel
{
    /** @use SdkModel<SearchPaperEntityShape> */
    use SdkModel;

    /**
     * Always `paper`.
     *
     * @var 'paper' $type
     */
    #[Required]
    public string $type = 'paper';

    /**
     * `self` describes the result itself. `mention` is something the result references.
     *
     * @var value-of<Relation> $relation
     */
    #[Required(enum: Relation::class)]
    public string $relation;

    /**
     * Title of the paper.
     */
    #[Required]
    public string $title;

    /**
     * Stable ID of the record. Always present for `self`; missing for mentions that couldn't be matched.
     */
    #[Optional]
    public ?string $id;

    /**
     * Format of the full text at `full_text_url`. `jats` is JATS XML.
     *
     * @var value-of<FullTextFormat>|null $fullTextFormat
     */
    #[Optional('full_text_format', enum: FullTextFormat::class)]
    public ?string $fullTextFormat;

    /**
     * Direct URL of the full text.
     */
    #[Optional('full_text_url')]
    public ?string $fullTextURL;

    /**
     * When the paper was published. `null` when unknown.
     */
    #[Optional('published_at', nullable: true)]
    public ?\DateTimeInterface $publishedAt;

    /**
     * Passage that matches your query, or the opening passage when you send only a paper ID.
     */
    #[Optional]
    public ?string $snippet;

    /**
     * URL of the paper's landing page.
     */
    #[Optional]
    public ?string $url;

    /**
     * `new SearchPaperEntity()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * SearchPaperEntity::with(relation: ..., title: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new SearchPaperEntity)->withRelation(...)->withTitle(...)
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
     * @param Relation|value-of<Relation> $relation
     * @param FullTextFormat|value-of<FullTextFormat>|null $fullTextFormat
     */
    public static function with(
        Relation|string $relation,
        string $title,
        ?string $id = null,
        FullTextFormat|string|null $fullTextFormat = null,
        ?string $fullTextURL = null,
        ?\DateTimeInterface $publishedAt = null,
        ?string $snippet = null,
        ?string $url = null,
    ): self {
        $self = new self;

        $self['relation'] = $relation;
        $self['title'] = $title;

        null !== $id && $self['id'] = $id;
        null !== $fullTextFormat && $self['fullTextFormat'] = $fullTextFormat;
        null !== $fullTextURL && $self['fullTextURL'] = $fullTextURL;
        null !== $publishedAt && $self['publishedAt'] = $publishedAt;
        null !== $snippet && $self['snippet'] = $snippet;
        null !== $url && $self['url'] = $url;

        return $self;
    }

    /**
     * `self` describes the result itself. `mention` is something the result references.
     *
     * @param Relation|value-of<Relation> $relation
     */
    public function withRelation(Relation|string $relation): self
    {
        $self = clone $this;
        $self['relation'] = $relation;

        return $self;
    }

    /**
     * Title of the paper.
     */
    public function withTitle(string $title): self
    {
        $self = clone $this;
        $self['title'] = $title;

        return $self;
    }

    /**
     * Always `paper`.
     *
     * @param 'paper' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * Stable ID of the record. Always present for `self`; missing for mentions that couldn't be matched.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * Format of the full text at `full_text_url`. `jats` is JATS XML.
     *
     * @param FullTextFormat|value-of<FullTextFormat> $fullTextFormat
     */
    public function withFullTextFormat(
        FullTextFormat|string $fullTextFormat
    ): self {
        $self = clone $this;
        $self['fullTextFormat'] = $fullTextFormat;

        return $self;
    }

    /**
     * Direct URL of the full text.
     */
    public function withFullTextURL(string $fullTextURL): self
    {
        $self = clone $this;
        $self['fullTextURL'] = $fullTextURL;

        return $self;
    }

    /**
     * When the paper was published. `null` when unknown.
     */
    public function withPublishedAt(?\DateTimeInterface $publishedAt): self
    {
        $self = clone $this;
        $self['publishedAt'] = $publishedAt;

        return $self;
    }

    /**
     * Passage that matches your query, or the opening passage when you send only a paper ID.
     */
    public function withSnippet(string $snippet): self
    {
        $self = clone $this;
        $self['snippet'] = $snippet;

        return $self;
    }

    /**
     * URL of the paper's landing page.
     */
    public function withURL(string $url): self
    {
        $self = clone $this;
        $self['url'] = $url;

        return $self;
    }
}
