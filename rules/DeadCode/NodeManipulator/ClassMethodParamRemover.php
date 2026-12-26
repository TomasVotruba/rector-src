<?php

declare(strict_types=1);

namespace Rector\DeadCode\NodeManipulator;

use PhpParser\Node\Expr;
use PhpParser\Node\Stmt\ClassMethod;
use Rector\NodeAnalyzer\ParamAnalyzer;
use Rector\Removing\NodeManipulator\ComplexNodeRemover;

final readonly class ClassMethodParamRemover
{
    public function __construct(
        private ParamAnalyzer $paramAnalyzer,
        private ComplexNodeRemover $complexNodeRemover
    ) {
    }

    /**
     * @param bool $keepRequiredParams keep a parameter without default value, as callers have to pass it
     */
    public function processRemoveParams(ClassMethod $classMethod, bool $keepRequiredParams = false): ?ClassMethod
    {
        $paramKeysToBeRemoved = [];
        foreach ($classMethod->params as $key => $param) {
            if ($keepRequiredParams && ! $param->default instanceof Expr && ! $param->variadic) {
                continue;
            }

            if ($this->paramAnalyzer->isParamUsedInClassMethod($classMethod, $param)) {
                continue;
            }

            $paramKeysToBeRemoved[] = $key;
        }

        if ($paramKeysToBeRemoved === []) {
            return null;
        }

        $removedParamKeys = $this->complexNodeRemover->processRemoveParamWithKeys($classMethod, $paramKeysToBeRemoved);
        if ($removedParamKeys !== []) {
            return $classMethod;
        }

        return null;
    }
}
