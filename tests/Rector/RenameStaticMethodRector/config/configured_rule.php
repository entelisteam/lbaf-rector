<?php

declare(strict_types=1);

use EntelisTeam\Lbaf\Rector\Rule\RenameStaticMethod;
use EntelisTeam\Lbaf\Rector\Rule\RenameStaticMethodRector;
use EntelisTeam\Lbaf\Rector\Tests\Rector\RenameStaticMethodRector\Source\Helper;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withConfiguredRule(RenameStaticMethodRector::class, [
        //класс удален из кода, как у реальных миграций
        new RenameStaticMethod('Legacy\\Missing\\Util', 'convert', 'New\\Place\\Converter', 'cast'),
        //метод переименован в том же классе
        new RenameStaticMethod(Helper::class, 'old', Helper::class, 'renamed'),
    ]);
