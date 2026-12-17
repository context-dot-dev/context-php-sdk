<?php

declare(strict_types=1);

namespace ContextDev\Brand\BrandLookupResponse;

use ContextDev\Brand\BrandLookupResponse\Brand\Address;
use ContextDev\Brand\BrandLookupResponse\Brand\Backdrop;
use ContextDev\Brand\BrandLookupResponse\Brand\Colors;
use ContextDev\Brand\BrandLookupResponse\Brand\Employees;
use ContextDev\Brand\BrandLookupResponse\Brand\Favicon;
use ContextDev\Brand\BrandLookupResponse\Brand\Font;
use ContextDev\Brand\BrandLookupResponse\Brand\Icon;
use ContextDev\Brand\BrandLookupResponse\Brand\Industry1 as Industry;
use ContextDev\Brand\BrandLookupResponse\Brand\Links;
use ContextDev\Brand\BrandLookupResponse\Brand\Logo;
use ContextDev\Brand\BrandLookupResponse\Brand\Socials;
use ContextDev\Brand\BrandLookupResponse\Brand\Stock;
use ContextDev\Brand\BrandLookupResponse\Brand\Styleguide;
use ContextDev\Brand\LogoAsset;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * The brand's identity, visual assets, website styles, and company details. Every field is always present: unknown values are `null` and empty lists are `[]`.
 *
 * @phpstan-import-type AddressShape from \ContextDev\Brand\BrandLookupResponse\Brand\Address
 * @phpstan-import-type BackdropShape from \ContextDev\Brand\BrandLookupResponse\Brand\Backdrop
 * @phpstan-import-type ColorsShape from \ContextDev\Brand\BrandLookupResponse\Brand\Colors
 * @phpstan-import-type EmployeesShape from \ContextDev\Brand\BrandLookupResponse\Brand\Employees
 * @phpstan-import-type FaviconShape from \ContextDev\Brand\BrandLookupResponse\Brand\Favicon
 * @phpstan-import-type FontShape from \ContextDev\Brand\BrandLookupResponse\Brand\Font
 * @phpstan-import-type IconShape from \ContextDev\Brand\BrandLookupResponse\Brand\Icon
 * @phpstan-import-type Industry1Shape from \ContextDev\Brand\BrandLookupResponse\Brand\Industry1
 * @phpstan-import-type LinksShape from \ContextDev\Brand\BrandLookupResponse\Brand\Links
 * @phpstan-import-type LogoShape from \ContextDev\Brand\BrandLookupResponse\Brand\Logo
 * @phpstan-import-type LogoAssetShape from \ContextDev\Brand\LogoAsset
 * @phpstan-import-type SocialsShape from \ContextDev\Brand\BrandLookupResponse\Brand\Socials
 * @phpstan-import-type StockShape from \ContextDev\Brand\BrandLookupResponse\Brand\Stock
 * @phpstan-import-type StyleguideShape from \ContextDev\Brand\BrandLookupResponse\Brand\Styleguide
 *
 * @phpstan-type BrandShape = array{
 *   address: null|Address|AddressShape,
 *   backdrops: list<Backdrop|BackdropShape>,
 *   colors: Colors|ColorsShape,
 *   description: string|null,
 *   domain: string,
 *   email: string|null,
 *   employees: Employees|EmployeesShape,
 *   favicon: null|Favicon|FaviconShape,
 *   fonts: list<Font|FontShape>,
 *   icon: Icon|IconShape,
 *   industries: list<Industry|Industry1Shape>,
 *   isNsfw: bool|null,
 *   language: string|null,
 *   links: Links|LinksShape,
 *   logo: Logo|LogoShape,
 *   logos: list<LogoAsset|LogoAssetShape>,
 *   name: string|null,
 *   phone: string|null,
 *   slogan: string|null,
 *   socials: Socials|SocialsShape,
 *   stock: null|Stock|StockShape,
 *   styleguide: null|Styleguide|StyleguideShape,
 * }
 */
final class Brand implements BaseModel
{
    /** @use SdkModel<BrandShape> */
    use SdkModel;

    /**
     * Physical address of the brand.
     */
    #[Required]
    public ?Address $address;

    /**
     * Backdrop images, such as social profile banners.
     *
     * @var list<Backdrop> $backdrops
     */
    #[Required(list: Backdrop::class)]
    public array $backdrops;

    /**
     * Brand colors.
     */
    #[Required]
    public Colors $colors;

    /**
     * Short description of the brand.
     */
    #[Required]
    public ?string $description;

    /**
     * Domain of the brand.
     */
    #[Required]
    public string $domain;

    /**
     * Contact email address.
     */
    #[Required]
    public ?string $email;

    /**
     * Employee headcount.
     */
    #[Required]
    public Employees $employees;

    /**
     * Icon browsers show in the tab of the brand's website. `null` when the website has none of its own.
     */
    #[Required]
    public ?Favicon $favicon;

    /**
     * Fonts the website uses.
     *
     * @var list<Font> $fonts
     */
    #[Required(list: Font::class)]
    public array $fonts;

    /**
     * Best square icon for each background.
     */
    #[Required]
    public Icon $icon;

    /**
     * Industries the brand operates in.
     *
     * @var list<Industry> $industries
     */
    #[Required(list: Industry::class)]
    public array $industries;

    /**
     * Whether the content is not safe for work (NSFW).
     */
    #[Required('is_nsfw')]
    public ?bool $isNsfw;

    /**
     * Language code of the brand's website, such as `en`.
     */
    #[Required]
    public ?string $language;

    /**
     * Key pages on the brand's website.
     */
    #[Required]
    public Links $links;

    /**
     * Best wide logo for each background.
     */
    #[Required]
    public Logo $logo;

    /**
     * Every logo and icon found, best first.
     *
     * @var list<LogoAsset> $logos
     */
    #[Required(list: LogoAsset::class)]
    public array $logos;

    /**
     * Brand name.
     */
    #[Required]
    public ?string $name;

    /**
     * Contact phone number.
     */
    #[Required]
    public ?string $phone;

    /**
     * Brand slogan or tagline.
     */
    #[Required]
    public ?string $slogan;

    /**
     * Social profile URLs by platform. Only platforms the brand is on are present.
     */
    #[Required]
    public Socials $socials;

    /**
     * Stock listing. `null` when the company is not publicly traded.
     */
    #[Required]
    public ?Stock $stock;

    /**
     * Styles measured on the website. A style the website does not use is `null`, and so is the whole styleguide when the website could not be read.
     */
    #[Required]
    public ?Styleguide $styleguide;

    /**
     * `new Brand()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Brand::with(
     *   address: ...,
     *   backdrops: ...,
     *   colors: ...,
     *   description: ...,
     *   domain: ...,
     *   email: ...,
     *   employees: ...,
     *   favicon: ...,
     *   fonts: ...,
     *   icon: ...,
     *   industries: ...,
     *   isNsfw: ...,
     *   language: ...,
     *   links: ...,
     *   logo: ...,
     *   logos: ...,
     *   name: ...,
     *   phone: ...,
     *   slogan: ...,
     *   socials: ...,
     *   stock: ...,
     *   styleguide: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Brand)
     *   ->withAddress(...)
     *   ->withBackdrops(...)
     *   ->withColors(...)
     *   ->withDescription(...)
     *   ->withDomain(...)
     *   ->withEmail(...)
     *   ->withEmployees(...)
     *   ->withFavicon(...)
     *   ->withFonts(...)
     *   ->withIcon(...)
     *   ->withIndustries(...)
     *   ->withIsNsfw(...)
     *   ->withLanguage(...)
     *   ->withLinks(...)
     *   ->withLogo(...)
     *   ->withLogos(...)
     *   ->withName(...)
     *   ->withPhone(...)
     *   ->withSlogan(...)
     *   ->withSocials(...)
     *   ->withStock(...)
     *   ->withStyleguide(...)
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
     * @param Address|AddressShape|null $address
     * @param list<Backdrop|BackdropShape> $backdrops
     * @param Colors|ColorsShape $colors
     * @param Employees|EmployeesShape $employees
     * @param Favicon|FaviconShape|null $favicon
     * @param list<Font|FontShape> $fonts
     * @param Icon|IconShape $icon
     * @param list<Industry|Industry1Shape> $industries
     * @param Links|LinksShape $links
     * @param Logo|LogoShape $logo
     * @param list<LogoAsset|LogoAssetShape> $logos
     * @param Socials|SocialsShape $socials
     * @param Stock|StockShape|null $stock
     * @param Styleguide|StyleguideShape|null $styleguide
     */
    public static function with(
        Address|array|null $address,
        array $backdrops,
        Colors|array $colors,
        ?string $description,
        string $domain,
        ?string $email,
        Employees|array $employees,
        Favicon|array|null $favicon,
        array $fonts,
        Icon|array $icon,
        array $industries,
        ?bool $isNsfw,
        ?string $language,
        Links|array $links,
        Logo|array $logo,
        array $logos,
        ?string $name,
        ?string $phone,
        ?string $slogan,
        Socials|array $socials,
        Stock|array|null $stock,
        Styleguide|array|null $styleguide,
    ): self {
        $self = new self;

        $self['address'] = $address;
        $self['backdrops'] = $backdrops;
        $self['colors'] = $colors;
        $self['description'] = $description;
        $self['domain'] = $domain;
        $self['email'] = $email;
        $self['employees'] = $employees;
        $self['favicon'] = $favicon;
        $self['fonts'] = $fonts;
        $self['icon'] = $icon;
        $self['industries'] = $industries;
        $self['isNsfw'] = $isNsfw;
        $self['language'] = $language;
        $self['links'] = $links;
        $self['logo'] = $logo;
        $self['logos'] = $logos;
        $self['name'] = $name;
        $self['phone'] = $phone;
        $self['slogan'] = $slogan;
        $self['socials'] = $socials;
        $self['stock'] = $stock;
        $self['styleguide'] = $styleguide;

        return $self;
    }

    /**
     * Physical address of the brand.
     *
     * @param Address|AddressShape|null $address
     */
    public function withAddress(Address|array|null $address): self
    {
        $self = clone $this;
        $self['address'] = $address;

        return $self;
    }

    /**
     * Backdrop images, such as social profile banners.
     *
     * @param list<Backdrop|BackdropShape> $backdrops
     */
    public function withBackdrops(array $backdrops): self
    {
        $self = clone $this;
        $self['backdrops'] = $backdrops;

        return $self;
    }

    /**
     * Brand colors.
     *
     * @param Colors|ColorsShape $colors
     */
    public function withColors(Colors|array $colors): self
    {
        $self = clone $this;
        $self['colors'] = $colors;

        return $self;
    }

    /**
     * Short description of the brand.
     */
    public function withDescription(?string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    /**
     * Domain of the brand.
     */
    public function withDomain(string $domain): self
    {
        $self = clone $this;
        $self['domain'] = $domain;

        return $self;
    }

    /**
     * Contact email address.
     */
    public function withEmail(?string $email): self
    {
        $self = clone $this;
        $self['email'] = $email;

        return $self;
    }

    /**
     * Employee headcount.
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
     * Icon browsers show in the tab of the brand's website. `null` when the website has none of its own.
     *
     * @param Favicon|FaviconShape|null $favicon
     */
    public function withFavicon(Favicon|array|null $favicon): self
    {
        $self = clone $this;
        $self['favicon'] = $favicon;

        return $self;
    }

    /**
     * Fonts the website uses.
     *
     * @param list<Font|FontShape> $fonts
     */
    public function withFonts(array $fonts): self
    {
        $self = clone $this;
        $self['fonts'] = $fonts;

        return $self;
    }

    /**
     * Best square icon for each background.
     *
     * @param Icon|IconShape $icon
     */
    public function withIcon(Icon|array $icon): self
    {
        $self = clone $this;
        $self['icon'] = $icon;

        return $self;
    }

    /**
     * Industries the brand operates in.
     *
     * @param list<Industry|Industry1Shape> $industries
     */
    public function withIndustries(array $industries): self
    {
        $self = clone $this;
        $self['industries'] = $industries;

        return $self;
    }

    /**
     * Whether the content is not safe for work (NSFW).
     */
    public function withIsNsfw(?bool $isNsfw): self
    {
        $self = clone $this;
        $self['isNsfw'] = $isNsfw;

        return $self;
    }

    /**
     * Language code of the brand's website, such as `en`.
     */
    public function withLanguage(?string $language): self
    {
        $self = clone $this;
        $self['language'] = $language;

        return $self;
    }

    /**
     * Key pages on the brand's website.
     *
     * @param Links|LinksShape $links
     */
    public function withLinks(Links|array $links): self
    {
        $self = clone $this;
        $self['links'] = $links;

        return $self;
    }

    /**
     * Best wide logo for each background.
     *
     * @param Logo|LogoShape $logo
     */
    public function withLogo(Logo|array $logo): self
    {
        $self = clone $this;
        $self['logo'] = $logo;

        return $self;
    }

    /**
     * Every logo and icon found, best first.
     *
     * @param list<LogoAsset|LogoAssetShape> $logos
     */
    public function withLogos(array $logos): self
    {
        $self = clone $this;
        $self['logos'] = $logos;

        return $self;
    }

    /**
     * Brand name.
     */
    public function withName(?string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * Contact phone number.
     */
    public function withPhone(?string $phone): self
    {
        $self = clone $this;
        $self['phone'] = $phone;

        return $self;
    }

    /**
     * Brand slogan or tagline.
     */
    public function withSlogan(?string $slogan): self
    {
        $self = clone $this;
        $self['slogan'] = $slogan;

        return $self;
    }

    /**
     * Social profile URLs by platform. Only platforms the brand is on are present.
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
     * Stock listing. `null` when the company is not publicly traded.
     *
     * @param Stock|StockShape|null $stock
     */
    public function withStock(Stock|array|null $stock): self
    {
        $self = clone $this;
        $self['stock'] = $stock;

        return $self;
    }

    /**
     * Styles measured on the website. A style the website does not use is `null`, and so is the whole styleguide when the website could not be read.
     *
     * @param Styleguide|StyleguideShape|null $styleguide
     */
    public function withStyleguide(Styleguide|array|null $styleguide): self
    {
        $self = clone $this;
        $self['styleguide'] = $styleguide;

        return $self;
    }
}
