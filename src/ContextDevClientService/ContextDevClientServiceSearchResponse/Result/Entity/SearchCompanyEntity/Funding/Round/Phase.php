<?php

declare(strict_types=1);

namespace ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity\SearchCompanyEntity\Funding\Round;

/**
 * Whether the round is the `initial` financing or an `extension`. `null` when unknown.
 */
enum Phase: string
{
    case INITIAL = 'initial';

    case EXTENSION = 'extension';
}
