<?php

declare(strict_types=1);

namespace ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity;

use ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity\SearchPersonEntity\Location;
use ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity\SearchPersonEntity\Match_;
use ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity\SearchPersonEntity\Relation;
use ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity\SearchPersonEntity\Role;
use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * A person with their name and any available professional details.
 *
 * @phpstan-import-type LocationShape from \ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity\SearchPersonEntity\Location
 * @phpstan-import-type MatchShape from \ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity\SearchPersonEntity\Match_
 * @phpstan-import-type RoleShape from \ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity\SearchPersonEntity\Role
 *
 * @phpstan-type SearchPersonEntityShape = array{
 *   name: string,
 *   relation: Relation|value-of<Relation>,
 *   type: 'person',
 *   id?: string|null,
 *   description?: string|null,
 *   isFounder?: bool|null,
 *   location?: null|Location|LocationShape,
 *   match?: null|Match_|MatchShape,
 *   profiles?: list<string>|null,
 *   role?: null|Role|RoleShape,
 *   schools?: list<string>|null,
 *   skills?: list<string>|null,
 *   yearsOfExperience?: int|null,
 * }
 */
final class SearchPersonEntity implements BaseModel
{
    /** @use SdkModel<SearchPersonEntityShape> */
    use SdkModel;

    /**
     * Always `person`.
     *
     * @var 'person' $type
     */
    #[Required]
    public string $type = 'person';

    /**
     * Full name.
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
     * What the person does.
     */
    #[Optional(nullable: true)]
    public ?string $description;

    /**
     * Whether the person is currently a founder or co-founder. `null` when unknown.
     */
    #[Optional('is_founder', nullable: true)]
    public ?bool $isFounder;

    /**
     * Where the person lives.
     */
    #[Optional]
    public ?Location $location;

    /**
     * How well the person matches the query. Returned only in `ultra` mode.
     */
    #[Optional]
    public ?Match_ $match;

    /**
     * Public professional profile URLs. Send one to `POST /people/enrich` as `social_urls` for the full profile.
     *
     * @var list<string>|null $profiles
     */
    #[Optional(list: 'string')]
    public ?array $profiles;

    /**
     * The person's current role.
     */
    #[Optional]
    public ?Role $role;

    /**
     * Schools attended.
     *
     * @var list<string>|null $schools
     */
    #[Optional(list: 'string')]
    public ?array $schools;

    /**
     * Professional skills.
     *
     * @var list<string>|null $skills
     */
    #[Optional(list: 'string')]
    public ?array $skills;

    /**
     * Years of professional experience. `null` when unknown.
     */
    #[Optional('years_of_experience', nullable: true)]
    public ?int $yearsOfExperience;

    /**
     * `new SearchPersonEntity()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * SearchPersonEntity::with(name: ..., relation: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new SearchPersonEntity)->withName(...)->withRelation(...)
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
     * @param Location|LocationShape|null $location
     * @param Match_|MatchShape|null $match
     * @param list<string>|null $profiles
     * @param Role|RoleShape|null $role
     * @param list<string>|null $schools
     * @param list<string>|null $skills
     */
    public static function with(
        string $name,
        Relation|string $relation,
        ?string $id = null,
        ?string $description = null,
        ?bool $isFounder = null,
        Location|array|null $location = null,
        Match_|array|null $match = null,
        ?array $profiles = null,
        Role|array|null $role = null,
        ?array $schools = null,
        ?array $skills = null,
        ?int $yearsOfExperience = null,
    ): self {
        $self = new self;

        $self['name'] = $name;
        $self['relation'] = $relation;

        null !== $id && $self['id'] = $id;
        null !== $description && $self['description'] = $description;
        null !== $isFounder && $self['isFounder'] = $isFounder;
        null !== $location && $self['location'] = $location;
        null !== $match && $self['match'] = $match;
        null !== $profiles && $self['profiles'] = $profiles;
        null !== $role && $self['role'] = $role;
        null !== $schools && $self['schools'] = $schools;
        null !== $skills && $self['skills'] = $skills;
        null !== $yearsOfExperience && $self['yearsOfExperience'] = $yearsOfExperience;

        return $self;
    }

    /**
     * Full name.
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
     * Always `person`.
     *
     * @param 'person' $type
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
     * What the person does.
     */
    public function withDescription(?string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    /**
     * Whether the person is currently a founder or co-founder. `null` when unknown.
     */
    public function withIsFounder(?bool $isFounder): self
    {
        $self = clone $this;
        $self['isFounder'] = $isFounder;

        return $self;
    }

    /**
     * Where the person lives.
     *
     * @param Location|LocationShape $location
     */
    public function withLocation(Location|array $location): self
    {
        $self = clone $this;
        $self['location'] = $location;

        return $self;
    }

    /**
     * How well the person matches the query. Returned only in `ultra` mode.
     *
     * @param Match_|MatchShape $match
     */
    public function withMatch(Match_|array $match): self
    {
        $self = clone $this;
        $self['match'] = $match;

        return $self;
    }

    /**
     * Public professional profile URLs. Send one to `POST /people/enrich` as `social_urls` for the full profile.
     *
     * @param list<string> $profiles
     */
    public function withProfiles(array $profiles): self
    {
        $self = clone $this;
        $self['profiles'] = $profiles;

        return $self;
    }

    /**
     * The person's current role.
     *
     * @param Role|RoleShape $role
     */
    public function withRole(Role|array $role): self
    {
        $self = clone $this;
        $self['role'] = $role;

        return $self;
    }

    /**
     * Schools attended.
     *
     * @param list<string> $schools
     */
    public function withSchools(array $schools): self
    {
        $self = clone $this;
        $self['schools'] = $schools;

        return $self;
    }

    /**
     * Professional skills.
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
     * Years of professional experience. `null` when unknown.
     */
    public function withYearsOfExperience(?int $yearsOfExperience): self
    {
        $self = clone $this;
        $self['yearsOfExperience'] = $yearsOfExperience;

        return $self;
    }
}
