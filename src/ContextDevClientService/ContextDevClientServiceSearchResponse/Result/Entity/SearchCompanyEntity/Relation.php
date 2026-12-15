<?php

declare(strict_types=1);

namespace ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity\SearchCompanyEntity;

/**
 * `self` describes the result itself. A `mention` is a record referenced by the result.
 */
enum Relation: string
{
    case SELF = 'self';

    case MENTION = 'mention';
}
