<?php

declare(strict_types=1);

namespace ContextDev\ContextDevSearchParams\Index;

use ContextDev\ContextDevSearchParams\Index\SearchPeopleIndex\Mode;
use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Attributes\Required;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * @phpstan-type SearchPeopleIndexShape = array{
 *   id: 'people', mode?: null|Mode|value-of<Mode>
 * }
 */
final class SearchPeopleIndex implements BaseModel
{
    /** @use SdkModel<SearchPeopleIndexShape> */
    use SdkModel;

    /**
     * Professional profiles, matched on role, company, and background.
     *
     * @var 'people' $id
     */
    #[Required]
    public string $id = 'people';

    /**
     * `fast` matches on role, location, and background in seconds, with queries up to 500 characters. `ultra` checks every person against each part of your query, adds a `match` score, and takes queries up to 5000 characters; it can take up to 30 seconds.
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
     * Professional profiles, matched on role, company, and background.
     *
     * @param 'people' $id
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * `fast` matches on role, location, and background in seconds, with queries up to 500 characters. `ultra` checks every person against each part of your query, adds a `match` score, and takes queries up to 5000 characters; it can take up to 30 seconds.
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
