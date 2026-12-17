<?php

declare(strict_types=1);

namespace ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity\SearchCompanyEntity;

/**
 * `self` describes the result itself. `mention` is something the result references.
 */
enum Relation: string
{
    case SELF = 'self';

    case MENTION = 'mention';
}
