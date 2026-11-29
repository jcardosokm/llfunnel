<?php

declare(strict_types=1);

namespace Llfunnel\PHPStan\Rules\Symfony;

use Llfunnel\PHPStan\Support\ProjectNamespace;
use PhpParser\Node;
use PHPStan\Analyser\Scope;
use PHPStan\Node\InClassMethodNode;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * @implements Rule<InClassMethodNode>
 */
readonly class StateMethodInheritDocRule implements Rule
{
    public const string IDENTIFIER = 'llfunnel.stateMethodInheritDoc';

    public const string TIP = 'Add a multi-line PHPDoc block containing @inheritDoc above the method, before any @param or @return tags.';

    private const array METHOD_INTERFACES = [
        'provide' => 'ApiPlatform\\State\\ProviderInterface',
        'process' => 'ApiPlatform\\State\\ProcessorInterface',
    ];

    public function __construct(private ProjectNamespace $projectNamespace)
    {
    }

    public function getNodeType(): string
    {
        return InClassMethodNode::class;
    }

    /**
     * {@inheritDoc}
     *
     * @return list<IdentifierRuleError>
     */
    public function processNode(Node $node, Scope $scope): array
    {
        $method     = $node->getOriginalNode();
        $methodName = $method->name->toLowerString();
        $interface  = self::METHOD_INTERFACES[$methodName] ?? null;
        if ($interface === null) {
            return [];
        }

        $namespace = $scope->getNamespace();
        if ($namespace === null || $this->projectNamespace->isProductionNamespace($namespace) === false) {
            return [];
        }

        $classReflection = $node->getClassReflection();
        if ($classReflection->isInterface() || $classReflection->implementsInterface($interface) === false) {
            return [];
        }

        $docComment = $method->getDocComment();
        if ($docComment !== null && str_contains($docComment->getText(), '@inheritDoc')) {
            return [];
        }

        return [
            RuleErrorBuilder::message(sprintf(
                'Method %s::%s() implements %s without @inheritDoc; add @inheritDoc to its docblock.',
                $classReflection->getDisplayName(),
                $method->name->name,
                $interface,
            ))
                ->identifier(self::IDENTIFIER)
                ->tip(self::TIP)
                ->build(),
        ];
    }
}
