<?php

declare(strict_types=1);

namespace ContextDev\Industry\IndustryGetNaicsResponse\Code;

/**
 * How well this code fits the company.
 */
enum Confidence: string
{
    case HIGH = 'high';

    case MEDIUM = 'medium';

    case LOW = 'low';
}
