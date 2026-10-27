<?php

namespace EntelisTeam\Lbaf\Rector\Tests\Rector\RenameStaticMethodRector\Fixture;

use Legacy\Missing\Util;
use Other\Util as OtherUtil;

class SkipOtherCalls
{
    public function run($value)
    {
        return Util::other($value) + OtherUtil::convert($value);
    }
}
