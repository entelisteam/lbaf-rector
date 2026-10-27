<?php

namespace EntelisTeam\Lbaf\Rector\Tests\Rector\RenameStaticMethodRector\Fixture;

use Legacy\Missing\Util;

class MoveToAnotherClass
{
    public function run($value)
    {
        return Util::convert($value) + \Legacy\Missing\Util::convert($value);
    }
}

?>
-----
<?php

namespace EntelisTeam\Lbaf\Rector\Tests\Rector\RenameStaticMethodRector\Fixture;

use Legacy\Missing\Util;

class MoveToAnotherClass
{
    public function run($value)
    {
        return \New\Place\Converter::cast($value) + \New\Place\Converter::cast($value);
    }
}

?>
