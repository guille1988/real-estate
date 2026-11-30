<?php

declare(strict_types=1);

use Pest\Rector\Set\PestSetList;
use Rector\CodeQuality\Rector\Isset_\IssetOnPropertyObjectToPropertyExistsRector;
use Rector\CodingStyle\Rector\Use_\SeparateMultiUseImportsRector;
use Rector\Config\RectorConfig;
use Rector\Php74\Rector\Closure\ClosureToArrowFunctionRector;
use Rector\Php85\Rector\Property\AddOverrideAttributeToOverriddenPropertiesRector;
use Rector\Privatization\Rector\MethodCall\PrivatizeLocalGetterToPropertyRector;
use RectorLaravel\Rector\FuncCall\AppToResolveRector;
use RectorLaravel\Rector\MethodCall\ConvertEnumerableToArrayToAllRector;
use RectorLaravel\Rector\StaticCall\DispatchToHelperFunctionsRector;
use RectorLaravel\Set\LaravelSetList;

return RectorConfig::configure()
    ->withPaths([
        __DIR__.'/app',
        __DIR__.'/bootstrap',
        __DIR__.'/config',
        __DIR__.'/database',
        __DIR__.'/lang',
        __DIR__.'/routes',
        __DIR__.'/tests',
    ])->withSkip([
        __DIR__.'/bootstrap/cache',
        __DIR__.'/tests/Fixtures',

        // Each rule below contradicts a rule of the project; nothing else is skipped.
        ClosureToArrowFunctionRector::class,          // a closure that does not fit on one line stays a closure
        SeparateMultiUseImportsRector::class,         // traits are listed on one line: use HasFactory, HasUuids;
        PrivatizeLocalGetterToPropertyRector::class,  // $user->isAdmin() is never replaced by the column
        AppToResolveRector::class,                    // the container is asked with app(), never resolve()
        ConvertEnumerableToArrayToAllRector::class,   // a collection becomes an array with toArray(), never all()
        AddOverrideAttributeToOverriddenPropertiesRector::class, // models declare $guarded and $hidden without attributes
        IssetOnPropertyObjectToPropertyExistsRector::class, // a null check is isset() or is_null(), never !== null
        DispatchToHelperFunctionsRector::class,       // a job dispatches itself: ConvertImageJob::dispatch(...), never dispatch(new ...)
    ])->withPreparedSets(
        deadCode: true,
        codeQuality: true,
        codingStyle: true,
        typeDeclarations: true,
        privatization: true,
        carbon: true,
        rectorPreset: true,
        phpunitCodeQuality: true,
    )->withSets([
        PestSetList::CODING_STYLE,
        LaravelSetList::LARAVEL_CODE_QUALITY,
        LaravelSetList::LARAVEL_COLLECTION,
    ])->withPhpSets();
