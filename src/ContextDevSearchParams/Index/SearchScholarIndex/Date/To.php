<?php

declare(strict_types=1);

namespace ContextDev\ContextDevSearchParams\Index\SearchScholarIndex\Date;

use ContextDev\Core\Concerns\SdkUnion;
use ContextDev\Core\Conversion\Contracts\Converter;
use ContextDev\Core\Conversion\Contracts\ConverterSource;

/**
 * Latest publish date, such as `2026-11-30`. A date alone includes that whole day (UTC).
 *
 * @phpstan-type ToVariants = string|\DateTimeInterface
 * @phpstan-type ToShape = ToVariants
 */
final class To implements ConverterSource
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
