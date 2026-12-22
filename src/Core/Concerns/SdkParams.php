<?php

declare(strict_types=1);

namespace ContextDev\Core\Concerns;

use ContextDev\Core\Conversion;
use ContextDev\Core\Conversion\DumpState;
use ContextDev\RequestOptions;

/**
 * @internal
 */
trait SdkParams
{
    /**
     * @param array<string, mixed>|RequestOptions|null $options
     *
     * @return array{array<string, mixed>, array<string, mixed>}
     */
    public static function parseRequest(mixed $params, array|RequestOptions|null $options): array
    {
        $converter = self::converter();
        $state = new DumpState;
        $dumped = (array) Conversion::dump($converter, value: $params, state: $state);

        // Only BaseClient has the client defaults to merge with request overrides.
        $opts = $options instanceof RequestOptions ? $options->toProperties() : ($options ?? []);

        if (!$state->canRetry) {
            $opts['maxRetries'] = 0;
        }

        // @phpstan-ignore-next-line return.type
        return [$dumped, $opts];
    }
}
