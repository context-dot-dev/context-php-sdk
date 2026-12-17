<?php

declare(strict_types=1);

namespace ContextDev\Batch\BatchListResponse\Data;

/**
 * `pending` is being validated or waiting for a slot, `queued` is ready to start, and `running` is scraping. `completed`, `cancelled`, and `failed` are final.
 */
enum Status: string
{
    case PENDING = 'pending';

    case QUEUED = 'queued';

    case RUNNING = 'running';

    case CANCELLING = 'cancelling';

    case COMPLETED = 'completed';

    case CANCELLED = 'cancelled';

    case FAILED = 'failed';
}
