<?php

declare(strict_types=1);

namespace ContextDev\ContextDevSearchParams\Index;

use ContextDev\ContextDevSearchParams\Index\SearchCompaniesIndex\Mode;
use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * @phpstan-type SearchCompaniesIndexShape = array{
 *   id: 'companies', mode?: null|Mode|value-of<Mode>
 * }
 */
final class SearchCompaniesIndex implements BaseModel
{
    /** @use SdkModel<SearchCompaniesIndexShape> */
    use SdkModel;

    /**
     * Company profiles with industry, size, and location.
     *
     * @var 'companies' $id
     */
    #[Required]
    public string $id = 'companies';

    /**
     * `fast` returns in about 2 seconds, with queries up to 500 characters. `ultra` checks every company against each part of your query and takes queries up to 5000 characters; it can take up to 20 seconds.
     *
     * @var value-of<Mode>|null $mode
     */
    #[Optional(enum: Mode::class)]
    public ?string $mode;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param Mode|value-of<Mode>|null $mode
     */
    public static function with(Mode|string|null $mode = null): self
    {
        $self = new self;

        null !== $mode && $self['mode'] = $mode;

        return $self;
    }

    /**
     * Company profiles with industry, size, and location.
     *
     * @param 'companies' $id
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * `fast` returns in about 2 seconds, with queries up to 500 characters. `ultra` checks every company against each part of your query and takes queries up to 5000 characters; it can take up to 20 seconds.
     *
     * @param Mode|value-of<Mode> $mode
     */
    public function withMode(Mode|string $mode): self
    {
        $self = clone $this;
        $self['mode'] = $mode;

        return $self;
    }
}
