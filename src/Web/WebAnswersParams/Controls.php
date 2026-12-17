<?php

declare(strict_types=1);

namespace ContextDev\Web\WebAnswersParams;

use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * Choose which sites the research can use.
 *
 * @phpstan-type ControlsShape = array{
 *   excludeSources?: list<string>|null, sources?: list<string>|null
 * }
 */
final class Controls implements BaseModel
{
    /** @use SdkModel<ControlsShape> */
    use SdkModel;

    /**
     * Never use these sites, sections, or pages. Same format as `sources`.
     *
     * @var list<string>|null $excludeSources
     */
    #[Optional(list: 'string')]
    public ?array $excludeSources;

    /**
     * Only use these sites, sections, or pages. `example.com` covers the whole site and its subdomains, `example.com/docs` one section, and `example.com/docs/setup.html` one page.
     *
     * @var list<string>|null $sources
     */
    #[Optional(list: 'string')]
    public ?array $sources;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<string>|null $excludeSources
     * @param list<string>|null $sources
     */
    public static function with(
        ?array $excludeSources = null,
        ?array $sources = null
    ): self {
        $self = new self;

        null !== $excludeSources && $self['excludeSources'] = $excludeSources;
        null !== $sources && $self['sources'] = $sources;

        return $self;
    }

    /**
     * Never use these sites, sections, or pages. Same format as `sources`.
     *
     * @param list<string> $excludeSources
     */
    public function withExcludeSources(array $excludeSources): self
    {
        $self = clone $this;
        $self['excludeSources'] = $excludeSources;

        return $self;
    }

    /**
     * Only use these sites, sections, or pages. `example.com` covers the whole site and its subdomains, `example.com/docs` one section, and `example.com/docs/setup.html` one page.
     *
     * @param list<string> $sources
     */
    public function withSources(array $sources): self
    {
        $self = clone $this;
        $self['sources'] = $sources;

        return $self;
    }
}
