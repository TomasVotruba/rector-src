<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPublicMethodParameterRector\Fixture;

final class KeepRequiredParam
{
    public function run($a, $b, $c = null)
    {
        echo $a;
    }
}

?>
-----
<?php

namespace Rector\Tests\DeadCode\Rector\ClassMethod\RemoveUnusedPublicMethodParameterRector\Fixture;

final class KeepRequiredParam
{
    public function run($a, $b)
    {
        echo $a;
    }
}

?>
