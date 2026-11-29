<?php

declare(strict_types=1);

namespace Llfunnel\PHPStan\Rules\Core;

use Llfunnel\PHPStan\Support\ProjectNamespace;
use PhpParser\Node;
use PHPStan\Analyser\Scope;
use PHPStan\Node\InClassNode;
use PHPStan\Reflection\ClassReflection;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * @implements Rule<InClassNode>
 */
readonly class ClassDesignRule implements Rule
{
    public const string IDENTIFIER = 'llfunnel.classDesign';

    public const string FINAL_TIP = 'Remove the final keyword from the class declaration.';

    public const string READONLY_TIP = 'Add the readonly keyword to the class declaration and remove redundant readonly modifiers '
        . 'from its properties.';

    public const string MUTABLE_TIP = 'Remove the readonly keyword from the class declaration; classes with this attribute must stay mutable.';

    /**
     * @param list<string> $readonlyNamespaceSegments
     * @param list<string> $mutableClassAttributes
     */
    public function __construct(
        private ProjectNamespace $projectNamespace,
        private bool $forbidFinal,
        private array $readonlyNamespaceSegments,
        private array $mutableClassAttributes,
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
        $namespace = $scope->getNamespace();
        if ($namespace === null || $this->projectNamespace->isProductionNamespace($namespace) === false) {
            return [];
        }

        $classReflection = $node->getClassReflection();
        if ($classReflection->isClass() === false || $classReflection->isAnonymous()) {
            return [];
        }

        $errors    = [];
        $className = $classReflection->getName();

        if ($this->forbidFinal && $classReflection->isFinalByKeyword()) {
            $errors[] = RuleErrorBuilder::message(
                sprintf('Class %s must not be declared final; remove the final keyword.', $className),
            )
                ->identifier(self::IDENTIFIER)
                ->tip(self::FINAL_TIP)
                ->build();
        }

        $isReadonly       = $classReflection->isReadOnly();
        $mutableAttribute = $this->findMutableAttribute($classReflection);

        if ($mutableAttribute !== null && $isReadonly) {
            $errors[] = RuleErrorBuilder::message(sprintf(
                'Class %s has #[%s] and must not be declared readonly; remove the readonly keyword.',
                $className,
                $mutableAttribute,
            ))
                ->identifier(self::IDENTIFIER)
                ->tip(self::MUTABLE_TIP)
                ->build();
        }

        if ($mutableAttribute === null && $isReadonly === false && $this->isReadonlyRole($namespace)) {
            $errors[] = RuleErrorBuilder::message(
                sprintf('Class %s in %s must be declared readonly; add the readonly keyword.', $className, $namespace),
            )
                ->identifier(self::IDENTIFIER)
                ->tip(self::READONLY_TIP)
                ->build();
        }

        return $errors;
    }

    private function isReadonlyRole(string $namespace): bool
    {
        $wrapped = '\\' . $namespace . '\\';

        return array_any(
            $this->readonlyNamespaceSegments,
            static fn(string $segment): bool => str_contains($wrapped, '\\' . trim($segment, '\\') . '\\'),
        );
    }

    private function findMutableAttribute(ClassReflection $classReflection): ?string
    {
        foreach ($classReflection->getAttributes() as $attribute) {
            if (in_array($attribute->getName(), $this->mutableClassAttributes, true)) {
                return $attribute->getName();
            }
        }

        return null;
    }
}
