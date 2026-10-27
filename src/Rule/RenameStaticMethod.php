<?php

declare(strict_types=1);

namespace EntelisTeam\Lbaf\Rector\Rule;

use PHPStan\Type\ObjectType;

/**
 * Конфигурация RenameStaticMethodRector: OldClass::oldMethod() → NewClass::newMethod()
 */
final class RenameStaticMethod
{
    public function __construct(
        public readonly string $oldClass,
        public readonly string $oldMethod,
        public readonly string $newClass,
        public readonly string $newMethod,
    )
    {
    }

    public function getOldObjectType(): ObjectType
    {
        return new ObjectType($this->oldClass);
    }

    public function hasClassChanged(): bool
    {
        return $this->oldClass !== $this->newClass;
    }
}
