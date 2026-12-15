<?php

declare(strict_types=1);

namespace ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity;

use ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity\SearchCompanyEntity\Employees;
use ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity\SearchCompanyEntity\Funding;
use ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity\SearchCompanyEntity\Headquarters;
use ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity\SearchCompanyEntity\Relation;
use ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity\SearchCompanyEntity\Revenue;
use ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity\SearchCompanyEntity\Socials;
use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * A company with its name and any available business details.
 *
 * @phpstan-import-type EmployeesShape from \ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity\SearchCompanyEntity\Employees
 * @phpstan-import-type FundingShape from \ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity\SearchCompanyEntity\Funding
 * @phpstan-import-type HeadquartersShape from \ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity\SearchCompanyEntity\Headquarters
 * @phpstan-import-type RevenueShape from \ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity\SearchCompanyEntity\Revenue
 * @phpstan-import-type SocialsShape from \ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity\SearchCompanyEntity\Socials
 *
 * @phpstan-type SearchCompanyEntityShape = array{
 *   name: string,
 *   relation: Relation|value-of<Relation>,
 *   type: 'company',
 *   id?: string|null,
 *   description?: string|null,
 *   domain?: string|null,
 *   employees?: null|Employees|EmployeesShape,
 *   foundedYear?: int|null,
 *   funding?: null|Funding|FundingShape,
 *   headquarters?: null|Headquarters|HeadquartersShape,
 *   industries?: list<string>|null,
 *   operatingStatus?: string|null,
 *   organizationType?: string|null,
 *   revenue?: null|Revenue|RevenueShape,
 *   socials?: null|Socials|SocialsShape,
 *   stockSymbols?: list<string>|null,
 * }
 */
final class SearchCompanyEntity implements BaseModel
{
    /** @use SdkModel<SearchCompanyEntityShape> */
    use SdkModel;

    /**
     * Always `company`.
     *
     * @var 'company' $type
     */
    #[Required]
    public string $type = 'company';

    /**
     * Company name or, if unavailable, its domain.
     */
    #[Required]
    public string $name;

    /**
     * `self` describes the result itself. A `mention` is a record referenced by the result.
     *
     * @var value-of<Relation> $relation
     */
    #[Required(enum: Relation::class)]
    public string $relation;

    /**
     * Stable identifier for the record. Always present for `self`. An unresolved mention has no ID.
     */
    #[Optional]
    public ?string $id;

    /**
     * What the company does.
     */
    #[Optional(nullable: true)]
    public ?string $description;

    /**
     * Website domain of the company.
     */
    #[Optional]
    public ?string $domain;

    /**
     * Employee headcount, as an exact count, a range, or both.
     */
    #[Optional]
    public ?Employees $employees;

    /**
     * Year the company was founded.
     */
    #[Optional('founded_year', nullable: true)]
    public ?int $foundedYear;

    /**
     * Funding history.
     */
    #[Optional]
    public ?Funding $funding;

    /**
     * Where the company is headquartered.
     */
    #[Optional]
    public ?Headquarters $headquarters;

    /**
     * Industries the company operates in.
     *
     * @var list<string>|null $industries
     */
    #[Optional(list: 'string')]
    public ?array $industries;

    /**
     * Operating status, such as `active`, `acquired`, or `closed`.
     */
    #[Optional('operating_status', nullable: true)]
    public ?string $operatingStatus;

    /**
     * Company type, such as `public_company` or `privately_held`.
     */
    #[Optional('organization_type', nullable: true)]
    public ?string $organizationType;

    /**
     * Estimated annual revenue range, in US dollars.
     */
    #[Optional]
    public ?Revenue $revenue;

    /**
     * Social profiles of the company.
     */
    #[Optional]
    public ?Socials $socials;

    /**
     * Known stock listings and ticker symbols.
     *
     * @var list<string>|null $stockSymbols
     */
    #[Optional('stock_symbols', list: 'string')]
    public ?array $stockSymbols;

    /**
     * `new SearchCompanyEntity()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * SearchCompanyEntity::with(name: ..., relation: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new SearchCompanyEntity)->withName(...)->withRelation(...)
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
     * @param Employees|EmployeesShape|null $employees
     * @param Funding|FundingShape|null $funding
     * @param Headquarters|HeadquartersShape|null $headquarters
     * @param list<string>|null $industries
     * @param Revenue|RevenueShape|null $revenue
     * @param Socials|SocialsShape|null $socials
     * @param list<string>|null $stockSymbols
     */
    public static function with(
        string $name,
        Relation|string $relation,
        ?string $id = null,
        ?string $description = null,
        ?string $domain = null,
        Employees|array|null $employees = null,
        ?int $foundedYear = null,
        Funding|array|null $funding = null,
        Headquarters|array|null $headquarters = null,
        ?array $industries = null,
        ?string $operatingStatus = null,
        ?string $organizationType = null,
        Revenue|array|null $revenue = null,
        Socials|array|null $socials = null,
        ?array $stockSymbols = null,
    ): self {
        $self = new self;

        $self['name'] = $name;
        $self['relation'] = $relation;

        null !== $id && $self['id'] = $id;
        null !== $description && $self['description'] = $description;
        null !== $domain && $self['domain'] = $domain;
        null !== $employees && $self['employees'] = $employees;
        null !== $foundedYear && $self['foundedYear'] = $foundedYear;
        null !== $funding && $self['funding'] = $funding;
        null !== $headquarters && $self['headquarters'] = $headquarters;
        null !== $industries && $self['industries'] = $industries;
        null !== $operatingStatus && $self['operatingStatus'] = $operatingStatus;
        null !== $organizationType && $self['organizationType'] = $organizationType;
        null !== $revenue && $self['revenue'] = $revenue;
        null !== $socials && $self['socials'] = $socials;
        null !== $stockSymbols && $self['stockSymbols'] = $stockSymbols;

        return $self;
    }

    /**
     * Company name or, if unavailable, its domain.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * `self` describes the result itself. A `mention` is a record referenced by the result.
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
     * Always `company`.
     *
     * @param 'company' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * Stable identifier for the record. Always present for `self`. An unresolved mention has no ID.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * What the company does.
     */
    public function withDescription(?string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    /**
     * Website domain of the company.
     */
    public function withDomain(string $domain): self
    {
        $self = clone $this;
        $self['domain'] = $domain;

        return $self;
    }

    /**
     * Employee headcount, as an exact count, a range, or both.
     *
     * @param Employees|EmployeesShape $employees
     */
    public function withEmployees(Employees|array $employees): self
    {
        $self = clone $this;
        $self['employees'] = $employees;

        return $self;
    }

    /**
     * Year the company was founded.
     */
    public function withFoundedYear(?int $foundedYear): self
    {
        $self = clone $this;
        $self['foundedYear'] = $foundedYear;

        return $self;
    }

    /**
     * Funding history.
     *
     * @param Funding|FundingShape $funding
     */
    public function withFunding(Funding|array $funding): self
    {
        $self = clone $this;
        $self['funding'] = $funding;

        return $self;
    }

    /**
     * Where the company is headquartered.
     *
     * @param Headquarters|HeadquartersShape $headquarters
     */
    public function withHeadquarters(Headquarters|array $headquarters): self
    {
        $self = clone $this;
        $self['headquarters'] = $headquarters;

        return $self;
    }

    /**
     * Industries the company operates in.
     *
     * @param list<string> $industries
     */
    public function withIndustries(array $industries): self
    {
        $self = clone $this;
        $self['industries'] = $industries;

        return $self;
    }

    /**
     * Operating status, such as `active`, `acquired`, or `closed`.
     */
    public function withOperatingStatus(?string $operatingStatus): self
    {
        $self = clone $this;
        $self['operatingStatus'] = $operatingStatus;

        return $self;
    }

    /**
     * Company type, such as `public_company` or `privately_held`.
     */
    public function withOrganizationType(?string $organizationType): self
    {
        $self = clone $this;
        $self['organizationType'] = $organizationType;

        return $self;
    }

    /**
     * Estimated annual revenue range, in US dollars.
     *
     * @param Revenue|RevenueShape $revenue
     */
    public function withRevenue(Revenue|array $revenue): self
    {
        $self = clone $this;
        $self['revenue'] = $revenue;

        return $self;
    }

    /**
     * Social profiles of the company.
     *
     * @param Socials|SocialsShape $socials
     */
    public function withSocials(Socials|array $socials): self
    {
        $self = clone $this;
        $self['socials'] = $socials;

        return $self;
    }

    /**
     * Known stock listings and ticker symbols.
     *
     * @param list<string> $stockSymbols
     */
    public function withStockSymbols(array $stockSymbols): self
    {
        $self = clone $this;
        $self['stockSymbols'] = $stockSymbols;

        return $self;
    }
}
