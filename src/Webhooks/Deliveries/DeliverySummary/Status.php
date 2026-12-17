<?php

declare(strict_types=1);

namespace ContextDev\Webhooks\Deliveries\DeliverySummary;

/**
 * `pending` is waiting to send, `delivering` is in progress, `retrying` is waiting for an automatic retry, `delivered` got a 2xx, `failed` has no automatic retries left, and `cancelled` lost its source or webhook.
 */
enum Status: string
{
    case PENDING = 'pending';

    case DELIVERING = 'delivering';

    case RETRYING = 'retrying';

    case DELIVERED = 'delivered';

    case FAILED = 'failed';

    case CANCELLED = 'cancelled';
}
