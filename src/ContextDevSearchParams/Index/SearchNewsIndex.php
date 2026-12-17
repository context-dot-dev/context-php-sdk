<?php

declare(strict_types=1);

namespace ContextDev\ContextDevSearchParams\Index;

use ContextDev\ContextDevSearchParams\Index\SearchNewsIndex\Country;
use ContextDev\ContextDevSearchParams\Index\SearchNewsIndex\Date;
use ContextDev\ContextDevSearchParams\Index\SearchNewsIndex\Highlights;
use ContextDev\ContextDevSearchParams\Index\SearchNewsIndex\Language;
use ContextDev\ContextDevSearchParams\Index\SearchNewsIndex\Type;
use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * Filter by one of `includeDomains`, `countries`, `languages`, or `types`, plus an optional `date`.
 *
 * @phpstan-import-type DateShape from \ContextDev\ContextDevSearchParams\Index\SearchNewsIndex\Date
 * @phpstan-import-type HighlightsShape from \ContextDev\ContextDevSearchParams\Index\SearchNewsIndex\Highlights
 *
 * @phpstan-type SearchNewsIndexShape = array{
 *   id: 'news',
 *   countries?: list<Country|value-of<Country>>|null,
 *   date?: null|Date|DateShape,
 *   highlights?: null|Highlights|HighlightsShape,
 *   includeDomains?: list<string>|null,
 *   languages?: list<Language|value-of<Language>>|null,
 *   types?: list<Type|value-of<Type>>|null,
 * }
 */
final class SearchNewsIndex implements BaseModel
{
    /** @use SdkModel<SearchNewsIndexShape> */
    use SdkModel;

    /**
     * News articles from publishers worldwide. 1 credit per 10 results.
     *
     * @var 'news' $id
     */
    #[Required]
    public string $id = 'news';

    /**
     * Only return articles from publishers in these countries (up to 3), as ISO 3166-1 alpha-2 codes such as `us`.
     *
     * @var list<value-of<Country>>|null $countries
     */
    #[Optional(list: Country::class)]
    public ?array $countries;

    /**
     * Publish date range.
     */
    #[Optional]
    public ?Date $date;

    /**
     * Also return the passages that best match your query. Send `{}` for the defaults. Adds 1 credit per 10 results.
     */
    #[Optional]
    public ?Highlights $highlights;

    /**
     * Only return articles from these publisher domains (up to 3), such as `reuters.com`.
     *
     * @var list<string>|null $includeDomains
     */
    #[Optional(list: 'string')]
    public ?array $includeDomains;

    /**
     * Only return articles in these languages (up to 3), as codes such as `en`.
     *
     * @var list<value-of<Language>>|null $languages
     */
    #[Optional(list: Language::class)]
    public ?array $languages;

    /**
     * Only return these types of coverage (up to 3), such as `press_release`.
     *
     * @var list<value-of<Type>>|null $types
     */
    #[Optional(list: Type::class)]
    public ?array $types;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<Country|value-of<Country>>|null $countries
     * @param Date|DateShape|null $date
     * @param Highlights|HighlightsShape|null $highlights
     * @param list<string>|null $includeDomains
     * @param list<Language|value-of<Language>>|null $languages
     * @param list<Type|value-of<Type>>|null $types
     */
    public static function with(
        ?array $countries = null,
        Date|array|null $date = null,
        Highlights|array|null $highlights = null,
        ?array $includeDomains = null,
        ?array $languages = null,
        ?array $types = null,
    ): self {
        $self = new self;

        null !== $countries && $self['countries'] = $countries;
        null !== $date && $self['date'] = $date;
        null !== $highlights && $self['highlights'] = $highlights;
        null !== $includeDomains && $self['includeDomains'] = $includeDomains;
        null !== $languages && $self['languages'] = $languages;
        null !== $types && $self['types'] = $types;

        return $self;
    }

    /**
     * News articles from publishers worldwide. 1 credit per 10 results.
     *
     * @param 'news' $id
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * Only return articles from publishers in these countries (up to 3), as ISO 3166-1 alpha-2 codes such as `us`.
     *
     * @param list<Country|value-of<Country>> $countries
     */
    public function withCountries(array $countries): self
    {
        $self = clone $this;
        $self['countries'] = $countries;

        return $self;
    }

    /**
     * Publish date range.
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
     * Also return the passages that best match your query. Send `{}` for the defaults. Adds 1 credit per 10 results.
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
     * Only return articles from these publisher domains (up to 3), such as `reuters.com`.
     *
     * @param list<string> $includeDomains
     */
    public function withIncludeDomains(array $includeDomains): self
    {
        $self = clone $this;
        $self['includeDomains'] = $includeDomains;

        return $self;
    }

    /**
     * Only return articles in these languages (up to 3), as codes such as `en`.
     *
     * @param list<Language|value-of<Language>> $languages
     */
    public function withLanguages(array $languages): self
    {
        $self = clone $this;
        $self['languages'] = $languages;

        return $self;
    }

    /**
     * Only return these types of coverage (up to 3), such as `press_release`.
     *
     * @param list<Type|value-of<Type>> $types
     */
    public function withTypes(array $types): self
    {
        $self = clone $this;
        $self['types'] = $types;

        return $self;
    }
}
