<?php

declare(strict_types=1);

namespace Llfunnel\PHPStan\Rules\Phpunit;

use Llfunnel\PHPStan\Support\ProjectNamespace;
use PhpParser\Node;
use PhpParser\Node\Attribute;
use PhpParser\Node\Expr\ClassConstFetch;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name;
use PhpParser\Node\Scalar\String_;
use PhpParser\Node\Stmt\Class_;
use PHPStan\Analyser\Scope;
use PHPStan\Node\InClassNode;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\TestCase;

/**
 * @implements Rule<InClassNode>
 */
readonly class TestClassCoversOneClassRule implements Rule
{
    public const string IDENTIFIER = 'llfunnel.testClassCoversOneClass';

    public const string TIP = 'Declare exactly one #[CoversClass(Target::class)] on a test class named and located to mirror '
        . 'Target (a *CommandHandler test may also cover its matching *Command), or #[CoversNothing] if it covers no class.';

    public function __construct(
        private ProjectNamespace $projectNamespace,
        private string $unitTestNamespaceSegment,
        private string $testClassSuffix,
    ) {
    }

    public function getNodeType(): string
    {
        return InClassNode::class;
    }

    /**
     * {@inheritDoc}
     *
     * @return list<IdentifierRuleError>
     */
    public function processNode(Node $node, Scope $scope): array
    {
        $originalNode = $node->getOriginalNode();
        if ($originalNode instanceof Class_ === false) {
            return [];
        }

        $classReflection = $node->getClassReflection();
        if ($classReflection->isAnonymous() || $classReflection->isAbstract()) {
            return [];
        }

        $testNamespace = $this->projectNamespace->testNamespace();
        if ($testNamespace === null) {
            return [];
        }

        $unitTestNamespace = $testNamespace . '\\' . $this->unitTestNamespaceSegment;
        $namespace         = $scope->getNamespace();
        if ($namespace === null || ProjectNamespace::isWithin($namespace, $unitTestNamespace) === false) {
            return [];
        }

        if ($classReflection->is(TestCase::class) === false) {
            return [];
        }

        [$hasCoversNothing, $covered] = $this->extractCoverageAttributes($originalNode, $scope);
        $testClassName                = $classReflection->getName();

        if ($hasCoversNothing) {
            return count($covered) === 0
                ? []
                : [$this->error(sprintf(
                    'Test class %s cannot combine #[CoversNothing] with #[CoversClass]; '
                    . 'remove #[CoversNothing] or all #[CoversClass] attributes.',
                    $testClassName,
                ))];
        }

        if (count($covered) === 0) {
            return [$this->error(sprintf(
                'Test class %s must declare exactly one #[CoversClass] attribute (or #[CoversNothing] if it covers no class).',
                $testClassName,
            ))];
        }

        $shortName = $classReflection->getNativeReflection()->getShortName();

        return $this->validateCoveredClasses($testClassName, $shortName, $covered, $unitTestNamespace);
    }

    /**
     * @return array{bool, list<?string>}
     */
    private function extractCoverageAttributes(Class_ $classNode, Scope $scope): array
    {
        $hasCoversNothing = false;
        $covered          = [];

        foreach ($classNode->attrGroups as $attrGroup) {
            foreach ($attrGroup->attrs as $attr) {
                $attrName = $scope->resolveName($attr->name);
                if ($attrName === CoversNothing::class) {
                    $hasCoversNothing = true;
                    continue;
                }

                if ($attrName === CoversClass::class) {
                    $covered[] = $this->extractCoveredClassName($attr, $scope);
                }
            }
        }

        return [$hasCoversNothing, $covered];
    }

    private function extractCoveredClassName(Attribute $attribute, Scope $scope): ?string
    {
        $firstArg = $attribute->args[0] ?? null;
        if ($firstArg === null) {
            return null;
        }

        $value = $firstArg->value;
        if ($value instanceof ClassConstFetch
            && $value->class instanceof Name
            && $value->name instanceof Identifier
            && $value->name->toLowerString() === 'class'
        ) {
            return $scope->resolveName($value->class);
        }

        if ($value instanceof String_) {
            return ltrim($value->value, '\\');
        }

        return null;
    }

    /**
     * @param non-empty-list<?string> $covered
     * @return list<IdentifierRuleError>
     */
    private function validateCoveredClasses(string $testClassName, string $shortName, array $covered, string $unitTestNamespace): array
    {
        $isCommandHandlerTest = str_ends_with($shortName, 'CommandHandler' . $this->testClassSuffix);
        $count                = count($covered);

        if ($isCommandHandlerTest === false && $count > 1) {
            return [$this->error(sprintf(
                'Test class %s declares %d #[CoversClass] attributes, but only 1 is allowed; '
                . 'split extra targets into their own {Covered}%s classes.',
                $testClassName,
                $count,
                $this->testClassSuffix,
            ))];
        }

        if ($isCommandHandlerTest && $count > 2) {
            return [$this->error(sprintf(
                'Test class %s declares %d #[CoversClass] attributes, but a *CommandHandler%s may cover at most '
                . 'its handler and matching *Command; split extra targets into their own {Covered}%s classes.',
                $testClassName,
                $count,
                $this->testClassSuffix,
                $this->testClassSuffix,
            ))];
        }

        if ($count === 2) {
            $primary = $this->resolveCommandHandlerPair($covered[0], $covered[1]);
            if ($primary === null) {
                return [$this->error(sprintf(
                    'Test class %s may only pair its *CommandHandler with its matching *Command; '
                    . 'move the extra target into its own {Covered}%s class.',
                    $testClassName,
                    $this->testClassSuffix,
                ))];
            }

            return $this->validateTargetMirror($testClassName, $primary, $unitTestNamespace);
        }

        $target = $covered[0];
        if ($target === null) {
            return [$this->error(sprintf(
                'Test class %s must pass a class literal to #[CoversClass].',
                $testClassName,
            ))];
        }

        return $this->validateTargetMirror($testClassName, $target, $unitTestNamespace);
    }

    private function resolveCommandHandlerPair(?string $first, ?string $second): ?string
    {
        if ($first === null || $second === null) {
            return null;
        }

        if ($this->isMatchingCommandPair($first, $second)) {
            return $first;
        }

        if ($this->isMatchingCommandPair($second, $first)) {
            return $second;
        }

        return null;
    }

    private function isMatchingCommandPair(string $handler, string $command): bool
    {
        if (str_ends_with($handler, 'CommandHandler') === false) {
            return false;
        }

        return substr($handler, 0, -strlen('Handler')) === $command;
    }

    /**
     * @return list<IdentifierRuleError>
     */
    private function validateTargetMirror(string $testClassName, string $target, string $unitTestNamespace): array
    {
        $relativeNamespace = $this->projectNamespace->relativeNamespace($target);
        if ($relativeNamespace === null || $relativeNamespace === '') {
            return [$this->error(sprintf(
                'Test class %s covers %s outside the %s namespace; use #[CoversNothing] for targets outside it.',
                $testClassName,
                $target,
                $this->projectNamespace->rootNamespace(),
            ))];
        }

        $expectedTestClass = $unitTestNamespace . '\\' . $relativeNamespace . $this->testClassSuffix;
        if ($testClassName !== $expectedTestClass) {
            return [$this->error(sprintf(
                'Test class %s covers %s, so it must be named and located at %s.',
                $testClassName,
                $target,
                $expectedTestClass,
            ))];
        }

        return [];
    }

    private function error(string $message): IdentifierRuleError
    {
        return RuleErrorBuilder::message($message)
            ->identifier(self::IDENTIFIER)
            ->tip(self::TIP)
            ->build();
    }
}
