<?php

declare(strict_types=1);

namespace ContextDev\ContextDevSearchParams\Index\SearchScholarIndex\Date;

use ContextDev\Core\Concerns\SdkUnion;
use ContextDev\Core\Conversion\Contracts\Converter;
use ContextDev\Core\Conversion\Contracts\ConverterSource;

/**
 * Earliest publish date, inclusive, as an ISO 8601 date or date-time such as `2026-11-01`.
 *
 * @phpstan-type FromVariants = string|\DateTimeInterface
 * @phpstan-type FromShape = FromVariants
 */
final class From implements ConverterSource
{
    use SdkUnion;

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return ['string', '\DateTimeInterface'];
    }
}
