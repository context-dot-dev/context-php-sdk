<?php

declare(strict_types=1);

namespace ContextDev\ContextDevSearchParams\Index;

use ContextDev\ContextDevSearchParams\Index\SearchScholarIndex\Date;
use ContextDev\ContextDevSearchParams\Index\SearchScholarIndex\Sort;
use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type DateShape from \ContextDev\ContextDevSearchParams\Index\SearchScholarIndex\Date
 *
 * @phpstan-type SearchScholarIndexShape = array{
 *   id: 'scholar', date?: null|Date|DateShape, sort?: null|Sort|value-of<Sort>
 * }
 */
final class SearchScholarIndex implements BaseModel
{
    /** @use SdkModel<SearchScholarIndexShape> */
    use SdkModel;

    /**
     * Research papers from arXiv, Europe PMC, bioRxiv, medRxiv, ChemRxiv and PubMed. 1 credit per 10 results.
     *
     * @var 'scholar' $id
     */
    #[Required]
    public string $id = 'scholar';

    /**
     * Publication date range. Undated papers are left out.
     */
    #[Optional]
    public ?Date $date;

    /**
     * `relevance` puts the closest matches first. `date_desc` puts the newest first and undated papers last. Both cover the top 250 matches.
     *
     * @var value-of<Sort>|null $sort
     */
    #[Optional(enum: Sort::class)]
    public ?string $sort;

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
     * @param Sort|value-of<Sort>|null $sort
     */
    public static function with(
        Date|array|null $date = null,
        Sort|string|null $sort = null
    ): self {
        $self = new self;

        null !== $date && $self['date'] = $date;
        null !== $sort && $self['sort'] = $sort;

        return $self;
    }

    /**
     * Research papers from arXiv, Europe PMC, bioRxiv, medRxiv, ChemRxiv and PubMed. 1 credit per 10 results.
     *
     * @param 'scholar' $id
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * Publication date range. Undated papers are left out.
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
     * `relevance` puts the closest matches first. `date_desc` puts the newest first and undated papers last. Both cover the top 250 matches.
     *
     * @param Sort|value-of<Sort> $sort
     */
    public function withSort(Sort|string $sort): self
    {
        $self = clone $this;
        $self['sort'] = $sort;

        return $self;
    }
}
