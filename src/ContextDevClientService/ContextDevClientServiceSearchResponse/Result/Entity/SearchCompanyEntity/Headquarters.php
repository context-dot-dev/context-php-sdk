<?php

declare(strict_types=1);

namespace ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity\SearchCompanyEntity;

use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * Where the company is headquartered.
 *
 * @phpstan-type HeadquartersShape = array{
 *   city?: string|null,
 *   countryCode?: string|null,
 *   postalCode?: string|null,
 *   region?: string|null,
 *   streetAddress?: string|null,
 * }
 */
final class Headquarters implements BaseModel
{
    /** @use SdkModel<HeadquartersShape> */
    use SdkModel;

    /**
     * City.
     */
    #[Optional(nullable: true)]
    public ?string $city;

    /**
     * ISO 3166-1 alpha-2 country code, such as `US`.
     */
    #[Optional('country_code', nullable: true)]
    public ?string $countryCode;

    /**
     * Postal code.
     */
    #[Optional('postal_code', nullable: true)]
    public ?string $postalCode;

    /**
     * State or region.
     */
    #[Optional(nullable: true)]
    public ?string $region;

    /**
     * Street address.
     */
    #[Optional('street_address', nullable: true)]
    public ?string $streetAddress;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(
        ?string $city = null,
        ?string $countryCode = null,
        ?string $postalCode = null,
        ?string $region = null,
        ?string $streetAddress = null,
    ): self {
        $self = new self;

        null !== $city && $self['city'] = $city;
        null !== $countryCode && $self['countryCode'] = $countryCode;
        null !== $postalCode && $self['postalCode'] = $postalCode;
        null !== $region && $self['region'] = $region;
        null !== $streetAddress && $self['streetAddress'] = $streetAddress;

        return $self;
    }

    /**
     * City.
     */
    public function withCity(?string $city): self
    {
        $self = clone $this;
        $self['city'] = $city;

        return $self;
    }

    /**
     * ISO 3166-1 alpha-2 country code, such as `US`.
     */
    public function withCountryCode(?string $countryCode): self
    {
        $self = clone $this;
        $self['countryCode'] = $countryCode;

        return $self;
    }

    /**
     * Postal code.
     */
    public function withPostalCode(?string $postalCode): self
    {
        $self = clone $this;
        $self['postalCode'] = $postalCode;

        return $self;
    }

    /**
     * State or region.
     */
    public function withRegion(?string $region): self
    {
        $self = clone $this;
        $self['region'] = $region;

        return $self;
    }

    /**
     * Street address.
     */
    public function withStreetAddress(?string $streetAddress): self
    {
        $self = clone $this;
        $self['streetAddress'] = $streetAddress;

        return $self;
    }
}
