<?php

declare(strict_types=1);

namespace EntelisTeam\Lbaf\Rector\Rule;

use InvalidArgumentException;
use PhpParser\Node;
use PhpParser\Node\Expr\StaticCall;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name\FullyQualified;
use Rector\Contract\Rector\ConfigurableRectorInterface;
use Rector\Rector\AbstractRector;
use Symplify\RuleDocGenerator\ValueObject\CodeSample\ConfiguredCodeSample;
use Symplify\RuleDocGenerator\ValueObject\RuleDefinition;

/**
 * Переименовывает статические вызовы, в том числе с переносом в другой класс.
 *
 * Замена встроенного Rector\Renaming\Rector\StaticCall\RenameStaticMethodRector:
 * в rector 2.8 он объявлен deprecated и вместо переименования бросает исключение
 */
final class RenameStaticMethodRector extends AbstractRector implements ConfigurableRectorInterface
{
    /**
     * @var RenameStaticMethod[]
     */
    private array $renames = [];

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Rename static method calls, optionally moving them to another class', [
            new ConfiguredCodeSample(
                'SomeClass::oldMethod();',
                'AnotherClass::newMethod();',
                [new RenameStaticMethod('SomeClass', 'oldMethod', 'AnotherClass', 'newMethod')],
            ),
        ]);
    }

    public function getNodeTypes(): array
    {
        return [StaticCall::class];
    }

    /**
     * @param StaticCall $node
     */
    public function refactor(Node $node): ?Node
    {
        foreach ($this->renames as $rename) {
            if (!$this->isName($node->name, $rename->oldMethod)) {
                continue;
            }
            if (!$this->isObjectType($node->class, $rename->getOldObjectType())) {
                continue;
            }

            $node->name = new Identifier($rename->newMethod);
            if ($rename->hasClassChanged()) {
                $node->class = new FullyQualified($rename->newClass);
            }
            return $node;
        }

        return null;
    }

    /**
     * @param mixed[] $configuration
     */
    public function configure(array $configuration): void
    {
        foreach ($configuration as $item) {
            if (!$item instanceof RenameStaticMethod) {
                throw new InvalidArgumentException(sprintf('Ожидается %s, передан %s', RenameStaticMethod::class, get_debug_type($item)));
            }
        }
        $this->renames = array_values($configuration);
    }
}
