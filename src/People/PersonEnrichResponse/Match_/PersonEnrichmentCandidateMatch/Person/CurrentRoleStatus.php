<?php

declare(strict_types=1);

namespace ContextDev\People\PersonEnrichResponse\Match_\PersonEnrichmentCandidateMatch\Person;

/**
 * Whether the person's current role is known. `present` means `current_role` is filled in, `none` means every role has ended, and `unknown` means it couldn't be confirmed either way.
 */
enum CurrentRoleStatus: string
{
    case PRESENT = 'present';

    case NONE = 'none';

    case UNKNOWN = 'unknown';
}
