<?php

declare(strict_types=1);

namespace ContextDev\Web\WebSearchParams\MarkdownOptions;

use ContextDev\Core\Concerns\SdkUnion;
use ContextDev\Core\Conversion\Contracts\Converter;
use ContextDev\Core\Conversion\Contracts\ConverterSource;
use ContextDev\Web\WebSearchParams\MarkdownOptions\IncludeFrames\UnionMember1;

/**
 * Which iframe contents to include in the Markdown. `auto` includes the ones that hold page content and skips ads and widgets. `true` includes every iframe; `false` includes none.
 *
 * @phpstan-type IncludeFramesVariants = bool|value-of<UnionMember1>
 * @phpstan-type IncludeFramesShape = IncludeFramesVariants
 */
final class IncludeFrames implements ConverterSource
{
    use SdkUnion;

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return ['bool', UnionMember1::class];
    }
}
