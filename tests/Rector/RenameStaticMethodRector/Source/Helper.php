<?php

declare(strict_types=1);

namespace EntelisTeam\Lbaf\Rector\Tests\Rector\RenameStaticMethodRector\Source;

class Helper
{
    public static function old(): int
    {
        return 1;
    }
}
