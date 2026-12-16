<?php

declare(strict_types=1);

namespace ContextDev\Brand\BrandLookupResponse\Brand;

use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * Physical address of the brand.
 *
 * @phpstan-type AddressShape = array{
 *   city: string|null,
 *   country: string|null,
 *   countryCode: string|null,
 *   postalCode: string|null,
 *   region: string|null,
 *   regionCode: string|null,
 *   streetAddress: string|null,
 * }
 */
final class Address implements BaseModel
{
    /** @use SdkModel<AddressShape> */
    use SdkModel;

    /**
     * City.
     */
    #[Required]
    public ?string $city;

    /**
     * Country name.
     */
    #[Required]
    public ?string $country;

    /**
     * ISO 3166-1 alpha-2 country code, such as `US`.
     */
    #[Required('country_code')]
    public ?string $countryCode;

    /**
     * Postal code.
     */
    #[Required('postal_code')]
    public ?string $postalCode;

    /**
     * State or region.
     */
    #[Required]
    public ?string $region;

    /**
     * State or region code, such as `CA`.
     */
    #[Required('region_code')]
    public ?string $regionCode;

    /**
     * Street address.
     */
    #[Required('street_address')]
    public ?string $streetAddress;

    /**
     * `new Address()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Address::with(
     *   city: ...,
     *   country: ...,
     *   countryCode: ...,
     *   postalCode: ...,
     *   region: ...,
     *   regionCode: ...,
     *   streetAddress: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Address)
     *   ->withCity(...)
     *   ->withCountry(...)
     *   ->withCountryCode(...)
     *   ->withPostalCode(...)
     *   ->withRegion(...)
     *   ->withRegionCode(...)
     *   ->withStreetAddress(...)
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
     */
    public static function with(
        ?string $city,
        ?string $country,
        ?string $countryCode,
        ?string $postalCode,
        ?string $region,
        ?string $regionCode,
        ?string $streetAddress,
    ): self {
        $self = new self;

        $self['city'] = $city;
        $self['country'] = $country;
        $self['countryCode'] = $countryCode;
        $self['postalCode'] = $postalCode;
        $self['region'] = $region;
        $self['regionCode'] = $regionCode;
        $self['streetAddress'] = $streetAddress;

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
     * Country name.
     */
    public function withCountry(?string $country): self
    {
        $self = clone $this;
        $self['country'] = $country;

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
     * State or region code, such as `CA`.
     */
    public function withRegionCode(?string $regionCode): self
    {
        $self = clone $this;
        $self['regionCode'] = $regionCode;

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
