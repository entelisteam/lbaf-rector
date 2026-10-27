<?php

namespace EntelisTeam\Lbaf\Rector\Tests\Unit;

use EntelisTeam\Lbaf\Rector\RectorMigrationManager;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use PHPUnit\Framework\TestCase;

final class ManagerTest extends TestCase
{
    //rector-тесты подгружают собственный InstalledVersions, и getRootPackage() в том же процессе
    //начинает указывать не на этот пакет
    #[RunInSeparateProcess]
    public function testGetDependenciesReturnsNonEmptyArray(): void
    {
        $dependencies = RectorMigrationManager::discoverProviders();

        self::assertIsArray($dependencies);
        self::assertNotEmpty($dependencies);
    }
}
