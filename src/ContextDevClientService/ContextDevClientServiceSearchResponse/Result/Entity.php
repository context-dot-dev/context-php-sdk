<?php

declare(strict_types=1);

namespace ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result;

use ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity\SearchCompanyEntity;
use ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity\SearchPaperEntity;
use ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity\SearchPersonEntity;
use ContextDev\Core\Concerns\SdkUnion;
use ContextDev\Core\Conversion\Contracts\Converter;
use ContextDev\Core\Conversion\Contracts\ConverterSource;

/**
 * A company with its name and any available business details.
 *
 * @phpstan-import-type SearchCompanyEntityShape from \ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity\SearchCompanyEntity
 * @phpstan-import-type SearchPersonEntityShape from \ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity\SearchPersonEntity
 * @phpstan-import-type SearchPaperEntityShape from \ContextDev\ContextDevClientService\ContextDevClientServiceSearchResponse\Result\Entity\SearchPaperEntity
 *
 * @phpstan-type EntityVariants = SearchCompanyEntity|SearchPersonEntity|SearchPaperEntity
 * @phpstan-type EntityShape = EntityVariants|SearchCompanyEntityShape|SearchPersonEntityShape|SearchPaperEntityShape
 */
final class Entity implements ConverterSource
{
    use SdkUnion;

    public static function discriminator(): string
    {
        return 'type';
    }

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return [
            'company' => SearchCompanyEntity::class,
            'person' => SearchPersonEntity::class,
            'paper' => SearchPaperEntity::class,
        ];
    }
}
