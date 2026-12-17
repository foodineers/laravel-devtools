<?php

declare(strict_types=1);

use Pest\Rector\Set\PestSetList;
use Rector\Config\RectorConfig;
use Rector\ValueObject\PhpVersion;
use RectorLaravel\Set\LaravelSetList;

return RectorConfig::configure()
    ->withPhpVersion(PhpVersion::PHP_85)
    ->withSets([
        PestSetList::CODING_STYLE,
        LaravelSetList::LARAVEL_ARRAYACCESS_TO_METHOD_CALL,
        LaravelSetList::LARAVEL_ARRAY_STR_FUNCTION_TO_STATIC_CALL,
        LaravelSetList::LARAVEL_CODE_QUALITY,
        LaravelSetList::LARAVEL_COLLECTION,
        LaravelSetList::LARAVEL_CONTAINER_STRING_TO_FULLY_QUALIFIED_NAME,
        LaravelSetList::LARAVEL_ELOQUENT_MAGIC_METHOD_TO_QUERY_BUILDER,
        LaravelSetList::LARAVEL_FACADE_ALIASES_TO_FULL_NAMES,
        LaravelSetList::LARAVEL_FACTORIES,
        LaravelSetList::LARAVEL_IF_HELPERS,
        LaravelSetList::LARAVEL_LEGACY_FACTORIES_TO_CLASSES,
    ])
    ->withImportNames(
        removeUnusedImports: true,
    )
    ->withCodeQualityLevel(50)
    ->withComposerBased(laravel: true)
<<<<<<< HEAD
    ->withCache(
        cacheDirectory: __DIR__ . '/.build/rector',
        cacheClass: FileCacheStorage::class,
    )
=======
    ->withCache(cacheDirectory: __DIR__ . '/.build/rector')
>>>>>>> 9f791ef44596530752b2038e50b4a19bd8369952
    ->withPaths([
        __DIR__ . '/src',
        __DIR__ . '/tests',
    ])
<<<<<<< HEAD
    ->withCodeQuality(50)
=======
>>>>>>> 9f791ef44596530752b2038e50b4a19bd8369952
    ->withPhpSets();
