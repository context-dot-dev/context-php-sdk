<?php

declare(strict_types=1);

namespace ContextDev\Brand\BrandLookupResponse\Brand;

use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * Key pages on the brand's website.
 *
 * @phpstan-type LinksShape = array{
 *   blog: string|null,
 *   careers: string|null,
 *   contact: string|null,
 *   pricing: string|null,
 *   privacy: string|null,
 *   terms: string|null,
 * }
 */
final class Links implements BaseModel
{
    /** @use SdkModel<LinksShape> */
    use SdkModel;

    /**
     * URL of the blog or newsroom.
     */
    #[Required]
    public ?string $blog;

    /**
     * URL of the careers page.
     */
    #[Required]
    public ?string $careers;

    /**
     * URL of the contact page.
     */
    #[Required]
    public ?string $contact;

    /**
     * URL of the pricing page.
     */
    #[Required]
    public ?string $pricing;

    /**
     * URL of the privacy policy.
     */
    #[Required]
    public ?string $privacy;

    /**
     * URL of the terms of service.
     */
    #[Required]
    public ?string $terms;

    /**
     * `new Links()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Links::with(
     *   blog: ..., careers: ..., contact: ..., pricing: ..., privacy: ..., terms: ...
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Links)
     *   ->withBlog(...)
     *   ->withCareers(...)
     *   ->withContact(...)
     *   ->withPricing(...)
     *   ->withPrivacy(...)
     *   ->withTerms(...)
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
        ?string $blog,
        ?string $careers,
        ?string $contact,
        ?string $pricing,
        ?string $privacy,
        ?string $terms,
    ): self {
        $self = new self;

        $self['blog'] = $blog;
        $self['careers'] = $careers;
        $self['contact'] = $contact;
        $self['pricing'] = $pricing;
        $self['privacy'] = $privacy;
        $self['terms'] = $terms;

        return $self;
    }

    /**
     * URL of the blog or newsroom.
     */
    public function withBlog(?string $blog): self
    {
        $self = clone $this;
        $self['blog'] = $blog;

        return $self;
    }

    /**
     * URL of the careers page.
     */
    public function withCareers(?string $careers): self
    {
        $self = clone $this;
        $self['careers'] = $careers;

        return $self;
    }

    /**
     * URL of the contact page.
     */
    public function withContact(?string $contact): self
    {
        $self = clone $this;
        $self['contact'] = $contact;

        return $self;
    }

    /**
     * URL of the pricing page.
     */
    public function withPricing(?string $pricing): self
    {
        $self = clone $this;
        $self['pricing'] = $pricing;

        return $self;
    }

    /**
     * URL of the privacy policy.
     */
    public function withPrivacy(?string $privacy): self
    {
        $self = clone $this;
        $self['privacy'] = $privacy;

        return $self;
    }

    /**
     * URL of the terms of service.
     */
    public function withTerms(?string $terms): self
    {
        $self = clone $this;
        $self['terms'] = $terms;

        return $self;
    }
}
