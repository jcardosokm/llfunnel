<?php

declare(strict_types=1);

namespace Llfunnel\PHPStan\Rules\Symfony;

use Llfunnel\PHPStan\Support\ProjectNamespace;
use PhpParser\Node;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Identifier;
use PhpParser\Node\Stmt\Return_;
use PHPStan\Analyser\Scope;
use PHPStan\Node\InClassMethodNode;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * @implements Rule<InClassMethodNode>
 */
readonly class NoThinFindWrapperRule implements Rule
{
    public const string IDENTIFIER = 'llfunnel.noThinFindWrapper';

    private const array THIN_FIND_METHODS = ['find', 'findBy', 'findOneBy'];

    public function __construct(
        private ProjectNamespace $projectNamespace,
        private ?string $repositoryBaseClass,
    ) {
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
        $repositoryBaseClass = $this->repositoryBaseClass;
        if ($repositoryBaseClass === null || $repositoryBaseClass === '') {
            return [];
        }

        $classReflection = $node->getClassReflection();
        if ($classReflection->getName() === $repositoryBaseClass || $classReflection->is($repositoryBaseClass) === false) {
            return [];
        }

        $namespace = $scope->getNamespace();
        if ($namespace === null || $this->projectNamespace->isProductionNamespace($namespace) === false) {
            return [];
        }

        $methodName = $node->getMethodReflection()->getName();
        foreach ($classReflection->getInterfaces() as $interface) {
            if ($interface->hasNativeMethod($methodName)) {
                return [];
            }
        }

        $stmts = $node->getOriginalNode()->stmts;
        if ($stmts === null || count($stmts) !== 1) {
            return [];
        }

        $onlyStmt = reset($stmts);
        if ($onlyStmt instanceof Return_ === false || $onlyStmt->expr instanceof MethodCall === false) {
            return [];
        }

        $call = $onlyStmt->expr;
        if ($call->var instanceof Variable === false || $call->var->name !== 'this' || $call->name instanceof Identifier === false) {
            return [];
        }

        $calledMethod = $call->name->name;
        if (in_array($calledMethod, self::THIN_FIND_METHODS, true) === false) {
            return [];
        }

        return [
            RuleErrorBuilder::message(sprintf(
                'Repository method %s::%s() is a thin wrapper around $this->%s(); call %s() directly at the call site instead.',
                $classReflection->getName(),
                $methodName,
                $calledMethod,
                $calledMethod,
            ))
                ->identifier(self::IDENTIFIER)
                ->tip(sprintf(
                    'Replace calls to %s() with direct ->%s(...) calls on the repository at each call site and delete %s() from %s.',
                    $methodName,
                    $calledMethod,
                    $methodName,
                    $classReflection->getName(),
                ))
                ->build(),
        ];
    }
}
