<?php

declare(strict_types=1);

namespace ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse;

use ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity;
use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type EntityVariants from \ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity
 * @phpstan-import-type EntityShape from \ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity
 *
 * @phpstan-type ResultShape = array{
 *   description: string,
 *   entities: list<EntityShape>,
 *   publishedAt: \DateTimeInterface|null,
 *   title: string,
 *   url: string,
 *   highlights?: list<string>|null,
 * }
 */
final class Result implements BaseModel
{
    /** @use SdkModel<ResultShape> */
    use SdkModel;

    /**
     * Short summary of the result.
     */
    #[Required]
    public string $description;

    /**
     * Records describing the result (`self`) or referenced by it (`mention`). Multiple records can share a type. Omitted details were not provided, `null` means unknown, and an empty list means no known entries. Skip types you do not recognize.
     *
     * @var list<EntityVariants> $entities
     */
    #[Required(list: Entity::class)]
    public array $entities;

    /**
     * Publish date, in ISO 8601. `null` when unknown.
     */
    #[Required('published_at')]
    public ?\DateTimeInterface $publishedAt;

    /**
     * Page title, headline, paper title, person's name, or company name.
     */
    #[Required]
    public string $title;

    /**
     * Link to the page, article, paper, LinkedIn profile, or company website.
     */
    #[Required]
    public string $url;

    /**
     * Passages of the result that best match your query. Returned when you send `highlights`.
     *
     * @var list<string>|null $highlights
     */
    #[Optional(list: 'string')]
    public ?array $highlights;

    /**
     * `new Result()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Result::with(
     *   description: ..., entities: ..., publishedAt: ..., title: ..., url: ...
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Result)
     *   ->withDescription(...)
     *   ->withEntities(...)
     *   ->withPublishedAt(...)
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
     * @param list<EntityShape> $entities
     * @param list<string>|null $highlights
     */
    public static function with(
        string $description,
        array $entities,
        ?\DateTimeInterface $publishedAt,
        string $title,
        string $url,
        ?array $highlights = null,
    ): self {
        $self = new self;

        $self['description'] = $description;
        $self['entities'] = $entities;
        $self['publishedAt'] = $publishedAt;
        $self['title'] = $title;
        $self['url'] = $url;

        null !== $highlights && $self['highlights'] = $highlights;

        return $self;
    }

    /**
     * Short summary of the result.
     */
    public function withDescription(string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    /**
     * Records describing the result (`self`) or referenced by it (`mention`). Multiple records can share a type. Omitted details were not provided, `null` means unknown, and an empty list means no known entries. Skip types you do not recognize.
     *
     * @param list<EntityShape> $entities
     */
    public function withEntities(array $entities): self
    {
        $self = clone $this;
        $self['entities'] = $entities;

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
     * Page title, headline, paper title, person's name, or company name.
     */
    public function withTitle(string $title): self
    {
        $self = clone $this;
        $self['title'] = $title;

        return $self;
    }

    /**
     * Link to the page, article, paper, LinkedIn profile, or company website.
     */
    public function withURL(string $url): self
    {
        $self = clone $this;
        $self['url'] = $url;

        return $self;
    }

    /**
     * Passages of the result that best match your query. Returned when you send `highlights`.
     *
     * @param list<string> $highlights
     */
    public function withHighlights(array $highlights): self
    {
        $self = clone $this;
        $self['highlights'] = $highlights;

        return $self;
    }
}
