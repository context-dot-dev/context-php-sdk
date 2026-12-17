<?php

declare(strict_types=1);

namespace ContextDev\Brand;

use ContextDev\Brand\BrandSearchParams\Country;
use ContextDev\Brand\BrandSearchParams\Language;
use ContextDev\Brand\BrandSearchParams\QueryBy;
use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Concerns\SdkParams;
use ContextDev\Core\Contracts\BaseModel;

/**
 * Add brand autocomplete to any search box. Get up to 10 brands as your user types, ranked by popularity, each with a ready-to-use logo.
 *
 * Pass a result's `domain` to `POST /brand` for the complete brand.
 *
 * @see ContextDev\Services\BrandService::search()
 *
 * @phpstan-type BrandSearchParamsShape = array{
 *   query: string,
 *   autocomplete?: bool|null,
 *   country?: null|Country|value-of<Country>,
 *   language?: null|Language|value-of<Language>,
 *   queryBy?: list<QueryBy|value-of<QueryBy>>|null,
 *   tags?: list<string>|null,
 *   typoTolerance?: int|null,
 * }
 */
final class BrandSearchParams implements BaseModel
{
    /** @use SdkModel<BrandSearchParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Text the user has typed so far, such as `stri`, `stripe`, or `stripe.com`.
     */
    #[Required]
    public string $query;

    /**
     * Match as the user types, so `stri` finds Stripe. Set to `false` to match whole words only.
     */
    #[Optional]
    public ?bool $autocomplete;

    /**
     * Only return brands in this country, as an uppercase ISO 3166-1 alpha-2 code such as `US` or `GB`.
     *
     * @var value-of<Country>|null $country
     */
    #[Optional(enum: Country::class)]
    public ?string $country;

    /**
     * Only return brands with this primary language, such as `english` or `french`.
     *
     * @var value-of<Language>|null $language
     */
    #[Optional(enum: Language::class)]
    public ?string $language;

    /**
     * Fields to search: `name`, `domain`, or both, as a comma-separated list.
     *
     * @var list<value-of<QueryBy>>|null $queryBy
     */
    #[Optional(list: QueryBy::class)]
    public ?array $queryBy;

    /**
     * Comma-separated labels, such as `production,team-alpha`. Filter usage and logs by them.
     *
     * @var list<string>|null $tags
     */
    #[Optional(list: 'string')]
    public ?array $tags;

    /**
     * How many typos to allow. `0` requires exact spelling.
     */
    #[Optional]
    public ?int $typoTolerance;

    /**
     * `new BrandSearchParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BrandSearchParams::with(query: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BrandSearchParams)->withQuery(...)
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
     * @param Country|value-of<Country>|null $country
     * @param Language|value-of<Language>|null $language
     * @param list<QueryBy|value-of<QueryBy>>|null $queryBy
     * @param list<string>|null $tags
     */
    public static function with(
        string $query,
        ?bool $autocomplete = null,
        Country|string|null $country = null,
        Language|string|null $language = null,
        ?array $queryBy = null,
        ?array $tags = null,
        ?int $typoTolerance = null,
    ): self {
        $self = new self;

        $self['query'] = $query;

        null !== $autocomplete && $self['autocomplete'] = $autocomplete;
        null !== $country && $self['country'] = $country;
        null !== $language && $self['language'] = $language;
        null !== $queryBy && $self['queryBy'] = $queryBy;
        null !== $tags && $self['tags'] = $tags;
        null !== $typoTolerance && $self['typoTolerance'] = $typoTolerance;

        return $self;
    }

    /**
     * Text the user has typed so far, such as `stri`, `stripe`, or `stripe.com`.
     */
    public function withQuery(string $query): self
    {
        $self = clone $this;
        $self['query'] = $query;

        return $self;
    }

    /**
     * Match as the user types, so `stri` finds Stripe. Set to `false` to match whole words only.
     */
    public function withAutocomplete(bool $autocomplete): self
    {
        $self = clone $this;
        $self['autocomplete'] = $autocomplete;

        return $self;
    }

    /**
     * Only return brands in this country, as an uppercase ISO 3166-1 alpha-2 code such as `US` or `GB`.
     *
     * @param Country|value-of<Country> $country
     */
    public function withCountry(Country|string $country): self
    {
        $self = clone $this;
        $self['country'] = $country;

        return $self;
    }

    /**
     * Only return brands with this primary language, such as `english` or `french`.
     *
     * @param Language|value-of<Language> $language
     */
    public function withLanguage(Language|string $language): self
    {
        $self = clone $this;
        $self['language'] = $language;

        return $self;
    }

    /**
     * Fields to search: `name`, `domain`, or both, as a comma-separated list.
     *
     * @param list<QueryBy|value-of<QueryBy>> $queryBy
     */
    public function withQueryBy(array $queryBy): self
    {
        $self = clone $this;
        $self['queryBy'] = $queryBy;

        return $self;
    }

    /**
     * Comma-separated labels, such as `production,team-alpha`. Filter usage and logs by them.
     *
     * @param list<string> $tags
     */
    public function withTags(array $tags): self
    {
        $self = clone $this;
        $self['tags'] = $tags;

        return $self;
    }

    /**
     * How many typos to allow. `0` requires exact spelling.
     */
    public function withTypoTolerance(int $typoTolerance): self
    {
        $self = clone $this;
        $self['typoTolerance'] = $typoTolerance;

        return $self;
    }
}
