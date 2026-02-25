<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\Set\ValueObject\SetList;
use RectorLaravel\Set\LaravelLevelSetList;
use RectorLaravel\Set\LaravelSetList;

return RectorConfig::configure()
    ->withPaths([
        __DIR__.'/app',
        __DIR__.'/bootstrap',
        __DIR__.'/config',
        __DIR__.'/public',
        __DIR__.'/resources',
        __DIR__.'/routes',
        __DIR__.'/tests',
    ])
    ->withSkip([
        // Skip generated/compiled files
        __DIR__.'/bootstrap/cache',
    ])

    // Target your actual PHP version
    ->withPhpSets(php83: true) // Change to php82: true etc. to match your version

    // Laravel-specific upgrades (pick the version matching your app)
    ->withSets([
        // Code quality & modernisation
        SetList::CODE_QUALITY,
        SetList::DEAD_CODE,
        SetList::EARLY_RETURN,
        SetList::TYPE_DECLARATION,
        SetList::PRIVATIZATION,
        SetList::STRICT_BOOLEANS,
    ])

    // Import FQCNs instead of inline backslashes
    ->withImportNames(
        importNames: true,
        importDocBlockNames: true,
        importShortClasses: false,   // keep \Exception etc. short
        removeUnusedImports: true,
    )

    // PHPStan type-aware rules (improves type inference quality)
    ->withPreparedSets(
        typeDeclarations: true,
        codeQuality: true,
        deadCode: true,
        earlyReturn: true,
        privatization: true,
    );
