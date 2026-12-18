<?php

declare(strict_types=1);

namespace ContextDev\News\NewsSearchParams;

use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;
use ContextDev\News\NewsSearchParams\FilterBy\ArticleLanguage;
use ContextDev\News\NewsSearchParams\FilterBy\ArticleType;
use ContextDev\News\NewsSearchParams\FilterBy\Date;
use ContextDev\News\NewsSearchParams\FilterBy\SourceCountry;

/**
 * Narrow results by one of `sourceDomain`, `sourceCountry`, `articleLanguage`, or `articleType`, plus an optional `date`.
 *
 * @phpstan-import-type DateShape from \ContextDev\News\NewsSearchParams\FilterBy\Date
 *
 * @phpstan-type FilterByShape = array{
 *   articleLanguage?: list<ArticleLanguage|value-of<ArticleLanguage>>|null,
 *   articleType?: list<ArticleType|value-of<ArticleType>>|null,
 *   date?: null|Date|DateShape,
 *   primaryOnly?: bool|null,
 *   sourceCountry?: list<SourceCountry|value-of<SourceCountry>>|null,
 *   sourceDomain?: list<string>|null,
 * }
 */
final class FilterBy implements BaseModel
{
    /** @use SdkModel<FilterByShape> */
    use SdkModel;

    /**
     * Only return articles in these languages, as ISO 639 codes such as `en`.
     *
     * @var list<value-of<ArticleLanguage>>|null $articleLanguage
     */
    #[Optional(list: ArticleLanguage::class)]
    public ?array $articleLanguage;

    /**
     * Only return these types of coverage, such as `press_release`.
     *
     * @var list<value-of<ArticleType>>|null $articleType
     */
    #[Optional(list: ArticleType::class)]
    public ?array $articleType;

    /**
     * Publish date range, in epoch milliseconds. `from` must not be later than `to`.
     */
    #[Optional]
    public ?Date $date;

    /**
     * For company searches, return only articles with `match.level` set to `primary`. Defaults to false.
     */
    #[Optional]
    public ?bool $primaryOnly;

    /**
     * Only return articles from publishers in these countries, as ISO 3166-1 alpha-2 codes such as `us`.
     *
     * @var list<value-of<SourceCountry>>|null $sourceCountry
     */
    #[Optional(list: SourceCountry::class)]
    public ?array $sourceCountry;

    /**
     * Only return articles from these publisher domains, such as `reuters.com`.
     *
     * @var list<string>|null $sourceDomain
     */
    #[Optional(list: 'string')]
    public ?array $sourceDomain;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<ArticleLanguage|value-of<ArticleLanguage>>|null $articleLanguage
     * @param list<ArticleType|value-of<ArticleType>>|null $articleType
     * @param Date|DateShape|null $date
     * @param list<SourceCountry|value-of<SourceCountry>>|null $sourceCountry
     * @param list<string>|null $sourceDomain
     */
    public static function with(
        ?array $articleLanguage = null,
        ?array $articleType = null,
        Date|array|null $date = null,
        ?bool $primaryOnly = null,
        ?array $sourceCountry = null,
        ?array $sourceDomain = null,
    ): self {
        $self = new self;

        null !== $articleLanguage && $self['articleLanguage'] = $articleLanguage;
        null !== $articleType && $self['articleType'] = $articleType;
        null !== $date && $self['date'] = $date;
        null !== $primaryOnly && $self['primaryOnly'] = $primaryOnly;
        null !== $sourceCountry && $self['sourceCountry'] = $sourceCountry;
        null !== $sourceDomain && $self['sourceDomain'] = $sourceDomain;

        return $self;
    }

    /**
     * Only return articles in these languages, as ISO 639 codes such as `en`.
     *
     * @param list<ArticleLanguage|value-of<ArticleLanguage>> $articleLanguage
     */
    public function withArticleLanguage(array $articleLanguage): self
    {
        $self = clone $this;
        $self['articleLanguage'] = $articleLanguage;

        return $self;
    }

    /**
     * Only return these types of coverage, such as `press_release`.
     *
     * @param list<ArticleType|value-of<ArticleType>> $articleType
     */
    public function withArticleType(array $articleType): self
    {
        $self = clone $this;
        $self['articleType'] = $articleType;

        return $self;
    }

    /**
     * Publish date range, in epoch milliseconds. `from` must not be later than `to`.
     *
     * @param Date|DateShape $date
     */
    public function withDate(Date|array $date): self
    {
        $self = clone $this;
        $self['date'] = $date;

        return $self;
    }

    /**
     * For company searches, return only articles with `match.level` set to `primary`. Defaults to false.
     */
    public function withPrimaryOnly(bool $primaryOnly): self
    {
        $self = clone $this;
        $self['primaryOnly'] = $primaryOnly;

        return $self;
    }

    /**
     * Only return articles from publishers in these countries, as ISO 3166-1 alpha-2 codes such as `us`.
     *
     * @param list<SourceCountry|value-of<SourceCountry>> $sourceCountry
     */
    public function withSourceCountry(array $sourceCountry): self
    {
        $self = clone $this;
        $self['sourceCountry'] = $sourceCountry;

        return $self;
    }

    /**
     * Only return articles from these publisher domains, such as `reuters.com`.
     *
     * @param list<string> $sourceDomain
     */
    public function withSourceDomain(array $sourceDomain): self
    {
        $self = clone $this;
        $self['sourceDomain'] = $sourceDomain;

        return $self;
    }
}
