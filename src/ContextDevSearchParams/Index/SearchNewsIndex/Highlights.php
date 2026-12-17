<?php

declare(strict_types=1);

namespace ContextDev\ContextDevSearchParams\Index\SearchNewsIndex;

use ContextDev\Core\Attributes\Optional;
use ContextDev\Core\Concerns\SdkModel;
use ContextDev\Core\Contracts\BaseModel;

/**
 * Also return the passages that best match your query. Send `{}` for the defaults. Adds 1 credit per 10 results.
 *
 * @phpstan-type HighlightsShape = array{maxCharacters?: int|null}
 */
final class Highlights implements BaseModel
{
    /** @use SdkModel<HighlightsShape> */
    use SdkModel;

    /**
     * Maximum combined length of the passages per result, in characters.
     */
    #[Optional]
    public ?int $maxCharacters;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(?int $maxCharacters = null): self
    {
        $self = new self;

        null !== $maxCharacters && $self['maxCharacters'] = $maxCharacters;

        return $self;
    }

    /**
     * Maximum combined length of the passages per result, in characters.
     */
    public function withMaxCharacters(int $maxCharacters): self
    {
        $self = clone $this;
        $self['maxCharacters'] = $maxCharacters;

        return $self;
    }
}
