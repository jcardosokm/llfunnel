<?php

declare(strict_types=1);

namespace Llfunnel\PHPStan\Rules\Ddd;

use PhpParser\Node\Attribute;
use PhpParser\Node\Expr\ClassConstFetch;
use PhpParser\Node\Name;
use PhpParser\Node\Scalar\String_;
use PhpParser\Node\Stmt\Class_;
use PhpParser\Node\Stmt\GroupUse;
use PhpParser\Node\Stmt\Namespace_;
use PhpParser\Node\Stmt\Use_;

readonly class AllowedRepositoryResolver
{
    public function __construct(private ?string $repositoryBaseClass)
    {
    }

    /**
     * @return list<string>
     */
    public function resolve(Namespace_ $node): array
    {
        $allowed = [];

        foreach ($node->stmts as $stmt) {
            if ($stmt instanceof Class_) {
                $allowed = [...$allowed, ...$this->extractFromClass($stmt, $node)];
            }
        }

        return array_values(array_unique($allowed));
    }

    /**
     * @return list<string>
     */
    private function extractFromClass(Class_ $class, Namespace_ $node): array
    {
        $allowed = [];

        foreach ($class->attrGroups as $attrGroup) {
            foreach ($attrGroup->attrs as $attr) {
                if ($this->isEntityAttribute($attr)) {
                    $allowed = [...$allowed, ...$this->extractFromEntityAttribute($attr, $node)];
                }
            }
        }

        return $allowed;
    }

    private function isEntityAttribute(Attribute $attr): bool
    {
        $attrName = $attr->name->toString();

        return $attrName === 'Doctrine\ORM\Mapping\Entity'
            || $attrName === 'ORM\Entity'
            || $attrName === 'Entity'
            || str_ends_with($attrName, '\Entity');
    }

    /**
     * @return list<string>
     */
    private function extractFromEntityAttribute(Attribute $attr, Namespace_ $node): array
    {
        $allowed = [];

        foreach ($attr->args as $index => $arg) {
            $isRepositoryArgument = ($arg->name !== null && $arg->name->name === 'repositoryClass')
                || ($arg->name === null && $index === 0);

            if ($isRepositoryArgument === false) {
                continue;
            }

            if ($arg->value instanceof ClassConstFetch && $arg->value->class instanceof Name) {
                $className = ltrim($arg->value->class->toString(), '\\');
                $allowed = [...$allowed, ...$this->allowedRepositories($className, $node)];
            } elseif ($arg->value instanceof String_) {
                $allowed = [...$allowed, ...$this->allowedRepositories(ltrim($arg->value->value, '\\'), $node)];
            }
        }

        return $allowed;
    }

    /**
     * @return list<string>
     */
    private function allowedRepositories(string $className, Namespace_ $node): array
    {
        if ($this->isRepositoryBaseClass($className)) {
            return [];
        }

        return [$className, ...$this->resolveUseAliases($node, $className)];
    }

    private function isRepositoryBaseClass(string $className): bool
    {
        if ($this->repositoryBaseClass === null) {
            return false;
        }

        return $className === trim($this->repositoryBaseClass, '\\');
    }

    /**
     * @return list<string>
     */
    private function resolveUseAliases(Namespace_ $node, string $className): array
    {
        $allowed = [];

        foreach ($node->stmts as $stmt) {
            if ($stmt instanceof Use_ === false && $stmt instanceof GroupUse === false) {
                continue;
            }

            $prefix = $stmt instanceof GroupUse ? $stmt->prefix->toString() . '\\' : '';

            foreach ($stmt->uses as $useItem) {
                if ($useItem->getAlias()?->toString() === $className || $useItem->name->getLast() === $className) {
                    $allowed[] = ltrim($prefix . $useItem->name->toString(), '\\');
                }
            }
        }

        return $allowed;
    }
}
