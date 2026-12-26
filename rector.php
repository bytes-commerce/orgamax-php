<?php

declare(strict_types=1);

use Rector\CodeQuality\Rector\Class_\InlineConstructorDefaultToPropertyRector;
use Rector\CodeQuality\Rector\FunctionLike\SimplifyUselessVariableRector;
use Rector\CodingStyle\Rector\FuncCall\CallUserFuncArrayToVariadicRector;
use Rector\Config\RectorConfig;
use Rector\DeadCode\Rector\ClassMethod\RemoveEmptyClassMethodRector;
use Rector\DeadCode\Rector\ClassMethod\RemoveUnusedPrivateMethodRector;
use Rector\TypeDeclaration\Rector\ClassMethod\AddParamTypeDeclarationRector;
use Rector\TypeDeclaration\Rector\ClassMethod\AddReturnTypeDeclarationRector;
use Rector\TypeDeclaration\Rector\ClassMethod\BoolReturnTypeFromBooleanConstReturnsRector;
use Rector\TypeDeclaration\Rector\ClassMethod\NumericReturnTypeFromStrictScalarReturnsRector;
use Rector\TypeDeclaration\Rector\ClassMethod\StringReturnTypeFromStrictScalarReturnsRector;
use Rector\TypeDeclaration\Rector\Property\TypedPropertyFromAssignsRector;

return RectorConfig::configure()
    ->withPaths([
        __DIR__ . '/src',
        __DIR__ . '/tests',
    ])
    ->withImportNames(removeUnusedImports: true)
    ->withTypeCoverageLevel(0)

    ->withPhpSets(php83: true)

    ->withRules([
        AddParamTypeDeclarationRector::class,
        AddReturnTypeDeclarationRector::class,
        TypedPropertyFromAssignsRector::class,
        BoolReturnTypeFromBooleanConstReturnsRector::class,
        NumericReturnTypeFromStrictScalarReturnsRector::class,
        StringReturnTypeFromStrictScalarReturnsRector::class,
        InlineConstructorDefaultToPropertyRector::class,
    ])

    ->withRules([
        RemoveEmptyClassMethodRector::class,
        RemoveUnusedPrivateMethodRector::class,
        SimplifyUselessVariableRector::class,
    ])

    ->withRules([
        CallUserFuncArrayToVariadicRector::class,
    ]);
