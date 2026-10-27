<?php

namespace EntelisTeam\Lbaf\Rector\Tests\Rector\RenameStaticMethodRector\Fixture;

use EntelisTeam\Lbaf\Rector\Tests\Rector\RenameStaticMethodRector\Source\ChildHelper;
use EntelisTeam\Lbaf\Rector\Tests\Rector\RenameStaticMethodRector\Source\Helper;

class RenameInSameClass
{
    public function run()
    {
        return Helper::old() + ChildHelper::old();
    }
}

?>
-----
<?php

namespace EntelisTeam\Lbaf\Rector\Tests\Rector\RenameStaticMethodRector\Fixture;

use EntelisTeam\Lbaf\Rector\Tests\Rector\RenameStaticMethodRector\Source\ChildHelper;
use EntelisTeam\Lbaf\Rector\Tests\Rector\RenameStaticMethodRector\Source\Helper;

class RenameInSameClass
{
    public function run()
    {
        return Helper::renamed() + ChildHelper::renamed();
    }
}

?>
