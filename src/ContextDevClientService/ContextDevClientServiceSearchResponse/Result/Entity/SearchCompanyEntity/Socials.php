<?php

declare(strict_types=1);

namespace ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity\SearchCompanyEntity;

use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * Social profiles of the company.
 *
 * @phpstan-type SocialsShape = array{
 *   crunchbase?: string|null,
 *   facebook?: string|null,
 *   github?: string|null,
 *   instagram?: string|null,
 *   linkedin?: string|null,
 *   wellfound?: string|null,
 *   x?: string|null,
 *   youtube?: string|null,
 * }
 */
final class Socials implements BaseModel
{
    /** @use SdkModel<SocialsShape> */
    use SdkModel;

    /**
     * Crunchbase profile URL. `null` when unknown.
     */
    #[Optional(nullable: true)]
    public ?string $crunchbase;

    /**
     * Facebook page URL. `null` when unknown.
     */
    #[Optional(nullable: true)]
    public ?string $facebook;

    /**
     * GitHub organization URL. `null` when unknown.
     */
    #[Optional(nullable: true)]
    public ?string $github;

    /**
     * Instagram profile URL. `null` when unknown.
     */
    #[Optional(nullable: true)]
    public ?string $instagram;

    /**
     * LinkedIn page URL. `null` when unknown.
     */
    #[Optional(nullable: true)]
    public ?string $linkedin;

    /**
     * Wellfound profile URL. `null` when unknown.
     */
    #[Optional(nullable: true)]
    public ?string $wellfound;

    /**
     * X (Twitter) profile URL. `null` when unknown.
     */
    #[Optional(nullable: true)]
    public ?string $x;

    /**
     * YouTube channel URL. `null` when unknown.
     */
    #[Optional(nullable: true)]
    public ?string $youtube;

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
        ?string $crunchbase = null,
        ?string $facebook = null,
        ?string $github = null,
        ?string $instagram = null,
        ?string $linkedin = null,
        ?string $wellfound = null,
        ?string $x = null,
        ?string $youtube = null,
    ): self {
        $self = new self;

        null !== $crunchbase && $self['crunchbase'] = $crunchbase;
        null !== $facebook && $self['facebook'] = $facebook;
        null !== $github && $self['github'] = $github;
        null !== $instagram && $self['instagram'] = $instagram;
        null !== $linkedin && $self['linkedin'] = $linkedin;
        null !== $wellfound && $self['wellfound'] = $wellfound;
        null !== $x && $self['x'] = $x;
        null !== $youtube && $self['youtube'] = $youtube;

        return $self;
    }

    /**
     * Crunchbase profile URL. `null` when unknown.
     */
    public function withCrunchbase(?string $crunchbase): self
    {
        $self = clone $this;
        $self['crunchbase'] = $crunchbase;

        return $self;
    }

    /**
     * Facebook page URL. `null` when unknown.
     */
    public function withFacebook(?string $facebook): self
    {
        $self = clone $this;
        $self['facebook'] = $facebook;

        return $self;
    }

    /**
     * GitHub organization URL. `null` when unknown.
     */
    public function withGitHub(?string $github): self
    {
        $self = clone $this;
        $self['github'] = $github;

        return $self;
    }

    /**
     * Instagram profile URL. `null` when unknown.
     */
    public function withInstagram(?string $instagram): self
    {
        $self = clone $this;
        $self['instagram'] = $instagram;

        return $self;
    }

    /**
     * LinkedIn page URL. `null` when unknown.
     */
    public function withLinkedin(?string $linkedin): self
    {
        $self = clone $this;
        $self['linkedin'] = $linkedin;

        return $self;
    }

    /**
     * Wellfound profile URL. `null` when unknown.
     */
    public function withWellfound(?string $wellfound): self
    {
        $self = clone $this;
        $self['wellfound'] = $wellfound;

        return $self;
    }

    /**
     * X (Twitter) profile URL. `null` when unknown.
     */
    public function withX(?string $x): self
    {
        $self = clone $this;
        $self['x'] = $x;

        return $self;
    }

    /**
     * YouTube channel URL. `null` when unknown.
     */
    public function withYoutube(?string $youtube): self
    {
        $self = clone $this;
        $self['youtube'] = $youtube;

        return $self;
    }
}
