<?php

declare(strict_types=1);

namespace Llfunnel\PHPStan\Rules\Symfony;

use Doctrine\ORM\Mapping\Entity;
use Llfunnel\PHPStan\Support\ProjectNamespace;
use PhpParser\Node;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Stmt\Class_;
use PHPStan\Analyser\Scope;
use PHPStan\Node\InClassNode;
use PHPStan\Reflection\AttributeReflection;
use PHPStan\Reflection\ClassReflection;
use PHPStan\Reflection\Php\PhpPropertyReflection;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use PHPStan\Type\Type;
use PHPStan\Type\TypeTraverser;
use Symfony\Component\Validator\Constraints\Valid;

/**
 * @implements Rule<InClassNode>
 */
readonly class NoAssertValidOnEntityCommandPropertyRule implements Rule
{
    public const string IDENTIFIER = 'llfunnel.noAssertValidOnEntityCommandProperty';

    public const string TIP = 'Remove #[Assert\Valid] from the entity-typed property and enforce domain invariants with '
        . 'constraints on the command class or inside the handler. #[Assert\Valid] stays allowed on nested DTOs.';

    public function __construct(
        private ProjectNamespace $projectNamespace,
        private string $commandNamespace,
        private string $entityNamespace,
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
        if ($classReflection->isAnonymous()) {
            return [];
        }

        $namespace = $scope->getNamespace();
        if ($namespace === null || $this->projectNamespace->isProductionNamespace($namespace) === false) {
            return [];
        }

        if ($this->inNamespacePath($namespace, $this->commandNamespace) === false) {
            return [];
        }

        $errors = [];
        foreach ($this->findDeclaredProperties($originalNode) as $propertyName => $line) {
            if ($classReflection->hasNativeProperty($propertyName) === false) {
                continue;
            }

            $property = $classReflection->getNativeProperty($propertyName);
            if ($this->hasAssertValid($property) === false) {
                continue;
            }

            $entityClassName = $this->findEntityClassName($property->getReadableType());
            if ($entityClassName === null) {
                continue;
            }

            $errors[] = RuleErrorBuilder::message(sprintf(
                'Command property %s::$%s holds entity %s and must not use #[Assert\Valid]; '
                . 'remove #[Assert\Valid] and validate invariants with command constraints.',
                $classReflection->getName(),
                $propertyName,
                $entityClassName,
            ))
                ->line($line)
                ->identifier(self::IDENTIFIER)
                ->tip(self::TIP)
                ->build();
        }

        return $errors;
    }

    /**
     * @return array<string, int>
     */
    private function findDeclaredProperties(Class_ $classNode): array
    {
        $found = [];

        foreach ($classNode->getProperties() as $propertyNode) {
            foreach ($propertyNode->props as $prop) {
                $found[$prop->name->toString()] = $propertyNode->getStartLine();
            }
        }

        $constructor = $classNode->getMethod('__construct');
        if ($constructor === null) {
            return $found;
        }

        foreach ($constructor->params as $param) {
            if ($param->flags === 0 || $param->var instanceof Variable === false || is_string($param->var->name) === false) {
                continue;
            }

            $found[$param->var->name] = $param->getStartLine();
        }

        return $found;
    }

    private function hasAssertValid(PhpPropertyReflection $property): bool
    {
        return array_any(
            $property->getAttributes(),
            static fn(AttributeReflection $attribute): bool => $attribute->getName() === Valid::class,
        );
    }

    private function findEntityClassName(Type $type, int $depth = 0): ?string
    {
        if ($depth > 10) {
            return null;
        }

        $result = new class {
            public ?string $entityClassName = null;
        };

        TypeTraverser::map($type, function (Type $innerType, callable $traverse) use ($result, $depth): Type {
            if ($result->entityClassName !== null) {
                return $innerType;
            }

            foreach ($innerType->getObjectClassReflections() as $reflection) {
                if ($this->isEntity($reflection)) {
                    $result->entityClassName = $reflection->getName();

                    return $innerType;
                }
            }

            $traverse($innerType);

            if ($innerType->isIterable()->yes()) {
                $valueType = $innerType->getIterableValueType();
                if ($valueType->equals($innerType) === false) {
                    $found = $this->findEntityClassName($valueType, $depth + 1);
                    if ($found !== null) {
                        $result->entityClassName = $found;
                    }
                }
            }

            return $innerType;
        });

        return $result->entityClassName;
    }

    private function isEntity(ClassReflection $classReflection): bool
    {
        foreach ($classReflection->getAttributes() as $attribute) {
            if ($attribute->getName() === Entity::class) {
                return true;
            }
        }

        $className         = $classReflection->getName();
        $separatorPosition = strrpos($className, '\\');
        $namespace         = $separatorPosition === false ? '' : substr($className, 0, $separatorPosition);
        $relativeNamespace = $this->projectNamespace->relativeNamespace($namespace);
        if ($relativeNamespace === null) {
            return false;
        }

        return $this->inNamespacePath($relativeNamespace, $this->entityNamespace);
    }

    private function inNamespacePath(string $namespace, string $path): bool
    {
        $path = trim($path, '\\');
        if ($path === '') {
            return false;
        }

        return preg_match('/(?:^|\\\\)' . preg_quote($path, '/') . '(?:\\\\|$)/', $namespace) === 1;
    }
}
