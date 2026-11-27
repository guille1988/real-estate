<?php

declare(strict_types=1);

use Pest\Rector\Set\PestSetList;
use Rector\CodeQuality\Rector\FuncCall\CompactToVariablesRector;
use Rector\CodeQuality\Rector\Isset_\IssetOnPropertyObjectToPropertyExistsRector;
use Rector\CodingStyle\Rector\ArrowFunction\ArrowFunctionDelegatingCallToFirstClassCallableRector;
use Rector\CodingStyle\Rector\Catch_\CatchExceptionNameMatchingTypeRector;
use Rector\CodingStyle\Rector\ClassLike\NewlineBetweenClassLikeStmtsRector;
use Rector\CodingStyle\Rector\Use_\SeparateMultiUseImportsRector;
use Rector\Config\RectorConfig;
use Rector\DeadCode\Rector\Cast\RecastingRemovalRector;
use Rector\Php74\Rector\Closure\ClosureToArrowFunctionRector;
use Rector\Php81\Rector\Array_\ArrayToFirstClassCallableRector;
use Rector\Php85\Rector\Property\AddOverrideAttributeToOverriddenPropertiesRector;
use Rector\Privatization\Rector\ClassMethod\PrivatizeFinalClassMethodRector;
use Rector\Privatization\Rector\MethodCall\PrivatizeLocalGetterToPropertyRector;

return RectorConfig::configure()
    ->withPaths([
        __DIR__.'/app',
        __DIR__.'/bootstrap',
        __DIR__.'/config',
        __DIR__.'/database',
        __DIR__.'/routes',
        __DIR__.'/tests',
    ])->withSkip([
        __DIR__.'/bootstrap/cache',
        ClosureToArrowFunctionRector::class,
        CompactToVariablesRector::class,
        IssetOnPropertyObjectToPropertyExistsRector::class,
        PrivatizeFinalClassMethodRector::class,
        SeparateMultiUseImportsRector::class,
        CatchExceptionNameMatchingTypeRector::class,
        PrivatizeLocalGetterToPropertyRector::class,
        RecastingRemovalRector::class,
        NewlineBetweenClassLikeStmtsRector::class,
        ArrowFunctionDelegatingCallToFirstClassCallableRector::class,
        ArrayToFirstClassCallableRector::class,
        AddOverrideAttributeToOverriddenPropertiesRector::class,
    ])->withPreparedSets(
        deadCode: true,
        codeQuality: true,
        codingStyle: true,
        typeDeclarations: true,
        privatization: true,
    )->withSets([
        PestSetList::CODING_STYLE,
    ])->withPhpSets();
