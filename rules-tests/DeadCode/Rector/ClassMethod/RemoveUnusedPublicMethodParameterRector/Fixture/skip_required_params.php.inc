<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPublicMethodParameterRector\Fixture;

final class SkipRequiredParams
{
    public static function cast(array $a, \stdClass $stub, bool $isNested): array
    {
        return $a;
    }
}
