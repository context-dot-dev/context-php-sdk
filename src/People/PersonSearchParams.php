<?php

declare(strict_types=1);

namespace ContextDev\People;

use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Concerns\SdkParams;
use ContextDev\Core\Contracts\BaseModel;
use ContextDev\People\PersonSearchParams\Filters;
use ContextDev\People\PersonSearchParams\Function_;
use ContextDev\People\PersonSearchParams\Mode;
use ContextDev\People\PersonSearchParams\Seniority;
use ContextDev\People\PersonSearchParams\Type;
use ContextDev\People\PersonSearchParams\Zdr;

/**
 * Search 1 billion people in plain language, such as `VPs of sales at solar companies in California`, or with exact filters. Get their role, employer, skills, and profiles.
 *
 * Pages with no matches are free.
 *
 * @see ContextDev\Services\PeopleService::search()
 *
 * @phpstan-import-type FiltersShape from \ContextDev\People\PersonSearchParams\Filters
 *
 * @phpstan-type PersonSearchParamsShape = array{
 *   query: string,
 *   cursor?: string|null,
 *   filters?: null|Filters|FiltersShape,
 *   mode?: null|Mode|value-of<Mode>,
 *   tags?: list<string>|null,
 *   type: Type|value-of<Type>,
 *   zdr?: null|Zdr|value-of<Zdr>,
 *   cities?: list<string>|null,
 *   companyDomains?: list<string>|null,
 *   countries?: list<string>|null,
 *   excludedCompanyDomains?: list<string>|null,
 *   functions?: list<Function_|value-of<Function_>>|null,
 *   regions?: list<string>|null,
 *   seniorities?: list<Seniority|value-of<Seniority>>|null,
 *   skills?: list<string>|null,
 *   titles?: list<string>|null,
 *   yearsOfExperienceMax?: int|null,
 *   yearsOfExperienceMin?: int|null,
 * }
 */
final class PersonSearchParams implements BaseModel
{
    /** @use SdkModel<PersonSearchParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Describe the people you want, in plain language. Up to 500 characters in `fast` mode and 5000 in `ultra` mode.
     */
    #[Required]
    public string $query;

    /**
     * `next_cursor` from the previous page. Keep the same filters.
     */
    #[Optional]
    public ?string $cursor;

    /**
     * Filters every result must match.
     */
    #[Optional]
    public ?Filters $filters;

    /**
     * `fast` (10 credits) matches role, location, and background. `ultra` (50 credits) checks every person against each part of your query and adds a `match` score. It can take up to 30 seconds, so set your client timeout to match.
     *
     * @var value-of<Mode>|null $mode
     */
    #[Optional(enum: Mode::class)]
    public ?string $mode;

    /**
     * Labels for this request. Filter usage and logs by them in the dashboard or with `GET /org/logs`.
     *
     * @var list<string>|null $tags
     */
    #[Optional(list: 'string')]
    public ?array $tags;

    /**
     * Search with exact filters. Every result matches all of them.
     *
     * @var value-of<Type> $type
     */
    #[Required(enum: Type::class)]
    public string $type;

    /**
     * `enabled` turns on zero data retention. Returns 403 `ZDR_NOT_ENABLED` unless your organization has ZDR.
     *
     * @var value-of<Zdr>|null $zdr
     */
    #[Optional(enum: Zdr::class)]
    public ?string $zdr;

    /**
     * Cities people live in.
     *
     * @var list<string>|null $cities
     */
    #[Optional(list: 'string')]
    public ?array $cities;

    /**
     * Website domains of current employers to include, such as `stripe.com`.
     *
     * @var list<string>|null $companyDomains
     */
    #[Optional('company_domains', list: 'string')]
    public ?array $companyDomains;

    /**
     * Countries people live in, as ISO 3166-1 alpha-2 codes such as `US`.
     *
     * @var list<string>|null $countries
     */
    #[Optional(list: 'string')]
    public ?array $countries;

    /**
     * Website domains of current employers to exclude.
     *
     * @var list<string>|null $excludedCompanyDomains
     */
    #[Optional('excluded_company_domains', list: 'string')]
    public ?array $excludedCompanyDomains;

    /**
     * Job functions of the current role.
     *
     * @var list<value-of<Function_>>|null $functions
     */
    #[Optional(list: Function_::class)]
    public ?array $functions;

    /**
     * States or provinces people live in, by full name, such as `California`.
     *
     * @var list<string>|null $regions
     */
    #[Optional(list: 'string')]
    public ?array $regions;

    /**
     * Seniority levels of the current role.
     *
     * @var list<value-of<Seniority>>|null $seniorities
     */
    #[Optional(list: Seniority::class)]
    public ?array $seniorities;

    /**
     * Skills listed on the profile; any one matches.
     *
     * @var list<string>|null $skills
     */
    #[Optional(list: 'string')]
    public ?array $skills;

    /**
     * Current job titles. A title matches when it contains every word of an entry, so `vp sales` matches `VP of Sales, EMEA`.
     *
     * @var list<string>|null $titles
     */
    #[Optional(list: 'string')]
    public ?array $titles;

    /**
     * Maximum years of professional experience.
     */
    #[Optional('years_of_experience_max')]
    public ?int $yearsOfExperienceMax;

    /**
     * Minimum years of professional experience.
     */
    #[Optional('years_of_experience_min')]
    public ?int $yearsOfExperienceMin;

    /**
     * `new PersonSearchParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * PersonSearchParams::with(query: ..., type: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new PersonSearchParams)->withQuery(...)->withType(...)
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
     * @param Type|value-of<Type> $type
     * @param Filters|FiltersShape|null $filters
     * @param Mode|value-of<Mode>|null $mode
     * @param list<string>|null $tags
     * @param Zdr|value-of<Zdr>|null $zdr
     * @param list<string>|null $cities
     * @param list<string>|null $companyDomains
     * @param list<string>|null $countries
     * @param list<string>|null $excludedCompanyDomains
     * @param list<Function_|value-of<Function_>>|null $functions
     * @param list<string>|null $regions
     * @param list<Seniority|value-of<Seniority>>|null $seniorities
     * @param list<string>|null $skills
     * @param list<string>|null $titles
     */
    public static function with(
        string $query,
        Type|string $type,
        ?string $cursor = null,
        Filters|array|null $filters = null,
        Mode|string|null $mode = null,
        ?array $tags = null,
        Zdr|string|null $zdr = null,
        ?array $cities = null,
        ?array $companyDomains = null,
        ?array $countries = null,
        ?array $excludedCompanyDomains = null,
        ?array $functions = null,
        ?array $regions = null,
        ?array $seniorities = null,
        ?array $skills = null,
        ?array $titles = null,
        ?int $yearsOfExperienceMax = null,
        ?int $yearsOfExperienceMin = null,
    ): self {
        $self = new self;

        $self['query'] = $query;
        $self['type'] = $type;

        null !== $cursor && $self['cursor'] = $cursor;
        null !== $filters && $self['filters'] = $filters;
        null !== $mode && $self['mode'] = $mode;
        null !== $tags && $self['tags'] = $tags;
        null !== $zdr && $self['zdr'] = $zdr;
        null !== $cities && $self['cities'] = $cities;
        null !== $companyDomains && $self['companyDomains'] = $companyDomains;
        null !== $countries && $self['countries'] = $countries;
        null !== $excludedCompanyDomains && $self['excludedCompanyDomains'] = $excludedCompanyDomains;
        null !== $functions && $self['functions'] = $functions;
        null !== $regions && $self['regions'] = $regions;
        null !== $seniorities && $self['seniorities'] = $seniorities;
        null !== $skills && $self['skills'] = $skills;
        null !== $titles && $self['titles'] = $titles;
        null !== $yearsOfExperienceMax && $self['yearsOfExperienceMax'] = $yearsOfExperienceMax;
        null !== $yearsOfExperienceMin && $self['yearsOfExperienceMin'] = $yearsOfExperienceMin;

        return $self;
    }

    /**
     * Describe the people you want, in plain language. Up to 500 characters in `fast` mode and 5000 in `ultra` mode.
     */
    public function withQuery(string $query): self
    {
        $self = clone $this;
        $self['query'] = $query;

        return $self;
    }

    /**
     * `next_cursor` from the previous page. Keep the same filters.
     */
    public function withCursor(string $cursor): self
    {
        $self = clone $this;
        $self['cursor'] = $cursor;

        return $self;
    }

    /**
     * Filters every result must match.
     *
     * @param Filters|FiltersShape $filters
     */
    public function withFilters(Filters|array $filters): self
    {
        $self = clone $this;
        $self['filters'] = $filters;

        return $self;
    }

    /**
     * `fast` (10 credits) matches role, location, and background. `ultra` (50 credits) checks every person against each part of your query and adds a `match` score. It can take up to 30 seconds, so set your client timeout to match.
     *
     * @param Mode|value-of<Mode> $mode
     */
    public function withMode(Mode|string $mode): self
    {
        $self = clone $this;
        $self['mode'] = $mode;

        return $self;
    }

    /**
     * Labels for this request. Filter usage and logs by them in the dashboard or with `GET /org/logs`.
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
     * Search with exact filters. Every result matches all of them.
     *
     * @param Type|value-of<Type> $type
     */
    public function withType(Type|string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * `enabled` turns on zero data retention. Returns 403 `ZDR_NOT_ENABLED` unless your organization has ZDR.
     *
     * @param Zdr|value-of<Zdr> $zdr
     */
    public function withZdr(Zdr|string $zdr): self
    {
        $self = clone $this;
        $self['zdr'] = $zdr;

        return $self;
    }

    /**
     * Cities people live in.
     *
     * @param list<string> $cities
     */
    public function withCities(array $cities): self
    {
        $self = clone $this;
        $self['cities'] = $cities;

        return $self;
    }

    /**
     * Website domains of current employers to include, such as `stripe.com`.
     *
     * @param list<string> $companyDomains
     */
    public function withCompanyDomains(array $companyDomains): self
    {
        $self = clone $this;
        $self['companyDomains'] = $companyDomains;

        return $self;
    }

    /**
     * Countries people live in, as ISO 3166-1 alpha-2 codes such as `US`.
     *
     * @param list<string> $countries
     */
    public function withCountries(array $countries): self
    {
        $self = clone $this;
        $self['countries'] = $countries;

        return $self;
    }

    /**
     * Website domains of current employers to exclude.
     *
     * @param list<string> $excludedCompanyDomains
     */
    public function withExcludedCompanyDomains(
        array $excludedCompanyDomains
    ): self {
        $self = clone $this;
        $self['excludedCompanyDomains'] = $excludedCompanyDomains;

        return $self;
    }

    /**
     * Job functions of the current role.
     *
     * @param list<Function_|value-of<Function_>> $functions
     */
    public function withFunctions(array $functions): self
    {
        $self = clone $this;
        $self['functions'] = $functions;

        return $self;
    }

    /**
     * States or provinces people live in, by full name, such as `California`.
     *
     * @param list<string> $regions
     */
    public function withRegions(array $regions): self
    {
        $self = clone $this;
        $self['regions'] = $regions;

        return $self;
    }

    /**
     * Seniority levels of the current role.
     *
     * @param list<Seniority|value-of<Seniority>> $seniorities
     */
    public function withSeniorities(array $seniorities): self
    {
        $self = clone $this;
        $self['seniorities'] = $seniorities;

        return $self;
    }

    /**
     * Skills listed on the profile; any one matches.
     *
     * @param list<string> $skills
     */
    public function withSkills(array $skills): self
    {
        $self = clone $this;
        $self['skills'] = $skills;

        return $self;
    }

    /**
     * Current job titles. A title matches when it contains every word of an entry, so `vp sales` matches `VP of Sales, EMEA`.
     *
     * @param list<string> $titles
     */
    public function withTitles(array $titles): self
    {
        $self = clone $this;
        $self['titles'] = $titles;

        return $self;
    }

    /**
     * Maximum years of professional experience.
     */
    public function withYearsOfExperienceMax(int $yearsOfExperienceMax): self
    {
        $self = clone $this;
        $self['yearsOfExperienceMax'] = $yearsOfExperienceMax;

        return $self;
    }

    /**
     * Minimum years of professional experience.
     */
    public function withYearsOfExperienceMin(int $yearsOfExperienceMin): self
    {
        $self = clone $this;
        $self['yearsOfExperienceMin'] = $yearsOfExperienceMin;

        return $self;
    }
}
