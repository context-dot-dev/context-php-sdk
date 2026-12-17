<?php

declare(strict_types=1);

namespace ContextDev\ContextDevSearchParams;

use ContextDev\ContextDevSearchParams\Index\SearchCompaniesIndex;
use ContextDev\ContextDevSearchParams\Index\SearchNewsIndex;
use ContextDev\ContextDevSearchParams\Index\SearchPeopleIndex;
use ContextDev\ContextDevSearchParams\Index\SearchScholarIndex;
use ContextDev\ContextDevSearchParams\Index\SearchWebIndex;
use ContextDev\Core\Concerns\SdkUnion;
use ContextDev\Core\Conversion\Contracts\Converter;
use ContextDev\Core\Conversion\Contracts\ConverterSource;

/**
 * What to search: `web`, `news`, `scholar`, `people`, or `companies`, each with its own filters. Defaults to `web`.
 *
 * @phpstan-import-type SearchWebIndexShape from \ContextDev\ContextDevSearchParams\Index\SearchWebIndex
 * @phpstan-import-type SearchNewsIndexShape from \ContextDev\ContextDevSearchParams\Index\SearchNewsIndex
 * @phpstan-import-type SearchScholarIndexShape from \ContextDev\ContextDevSearchParams\Index\SearchScholarIndex
 * @phpstan-import-type SearchPeopleIndexShape from \ContextDev\ContextDevSearchParams\Index\SearchPeopleIndex
 * @phpstan-import-type SearchCompaniesIndexShape from \ContextDev\ContextDevSearchParams\Index\SearchCompaniesIndex
 *
 * @phpstan-type IndexVariants = SearchWebIndex|SearchNewsIndex|SearchScholarIndex|SearchPeopleIndex|SearchCompaniesIndex
 * @phpstan-type IndexShape = IndexVariants|SearchWebIndexShape|SearchNewsIndexShape|SearchScholarIndexShape|SearchPeopleIndexShape|SearchCompaniesIndexShape
 */
final class Index implements ConverterSource
{
    use SdkUnion;

    public static function discriminator(): string
    {
        return 'id';
    }

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return [
            'web' => SearchWebIndex::class,
            'news' => SearchNewsIndex::class,
            'scholar' => SearchScholarIndex::class,
            'people' => SearchPeopleIndex::class,
            'companies' => SearchCompaniesIndex::class,
        ];
    }
}
