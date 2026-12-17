<?php

declare(strict_types=1);

namespace ContextDev\ContextDevSearchParams\Index;

use ContextDev\ContextDevSearchParams\Index\SearchWebIndex\Date;
use ContextDev\ContextDevSearchParams\Index\SearchWebIndex\Highlights;
use ContextDev\ContextDevSearchParams\Index\SearchWebIndex\Language;
use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type DateShape from \ContextDev\ContextDevSearchParams\Index\SearchWebIndex\Date
 * @phpstan-import-type HighlightsShape from \ContextDev\ContextDevSearchParams\Index\SearchWebIndex\Highlights
 *
 * @phpstan-type SearchWebIndexShape = array{
 *   id: 'web',
 *   date?: null|Date|DateShape,
 *   excludeDomains?: list<string>|null,
 *   highlights?: null|Highlights|HighlightsShape,
 *   includeDomains?: list<string>|null,
 *   languages?: list<Language|value-of<Language>>|null,
 * }
 */
final class SearchWebIndex implements BaseModel
{
    /** @use SdkModel<SearchWebIndexShape> */
    use SdkModel;

    /**
     * The entire internet: pages, articles, papers, and docs. 1 credit per 10 results.
     *
     * @var 'web' $id
     */
    #[Required]
    public string $id = 'web';

    /**
     * Publish date range. Pages with no known publish date are left out.
     */
    #[Optional]
    public ?Date $date;

    /**
     * Leave out results from these domains, such as `pinterest.com`.
     *
     * @var list<string>|null $excludeDomains
     */
    #[Optional(list: 'string')]
    public ?array $excludeDomains;

    /**
     * Also return the passages that best match your query. Send `{}` for the defaults. Adds 1 credit per 10 results.
     */
    #[Optional]
    public ?Highlights $highlights;

    /**
     * Only return results from these domains, such as `arxiv.org`.
     *
     * @var list<string>|null $includeDomains
     */
    #[Optional(list: 'string')]
    public ?array $includeDomains;

    /**
     * Only return results in these languages, as codes such as `en` or `de`.
     *
     * @var list<value-of<Language>>|null $languages
     */
    #[Optional(list: Language::class)]
    public ?array $languages;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param Date|DateShape|null $date
     * @param list<string>|null $excludeDomains
     * @param Highlights|HighlightsShape|null $highlights
     * @param list<string>|null $includeDomains
     * @param list<Language|value-of<Language>>|null $languages
     */
    public static function with(
        Date|array|null $date = null,
        ?array $excludeDomains = null,
        Highlights|array|null $highlights = null,
        ?array $includeDomains = null,
        ?array $languages = null,
    ): self {
        $self = new self;

        null !== $date && $self['date'] = $date;
        null !== $excludeDomains && $self['excludeDomains'] = $excludeDomains;
        null !== $highlights && $self['highlights'] = $highlights;
        null !== $includeDomains && $self['includeDomains'] = $includeDomains;
        null !== $languages && $self['languages'] = $languages;

        return $self;
    }

    /**
     * The entire internet: pages, articles, papers, and docs. 1 credit per 10 results.
     *
     * @param 'web' $id
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * Publish date range. Pages with no known publish date are left out.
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
     * Leave out results from these domains, such as `pinterest.com`.
     *
     * @param list<string> $excludeDomains
     */
    public function withExcludeDomains(array $excludeDomains): self
    {
        $self = clone $this;
        $self['excludeDomains'] = $excludeDomains;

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
     * Only return results from these domains, such as `arxiv.org`.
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
     * Only return results in these languages, as codes such as `en` or `de`.
     *
     * @param list<Language|value-of<Language>> $languages
     */
    public function withLanguages(array $languages): self
    {
        $self = clone $this;
        $self['languages'] = $languages;

        return $self;
    }
}
