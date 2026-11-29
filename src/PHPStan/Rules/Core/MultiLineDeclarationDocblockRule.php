<?php

declare(strict_types=1);

namespace Llfunnel\PHPStan\Rules\Core;

use PhpParser\Node;
use PhpParser\Node\Stmt;
use PhpParser\Node\Stmt\Class_;
use PhpParser\Node\Stmt\ClassLike;
use PhpParser\Node\Stmt\ClassMethod;
use PhpParser\Node\Stmt\Enum_;
use PhpParser\Node\Stmt\Function_;
use PhpParser\Node\Stmt\Interface_;
use PhpParser\Node\Stmt\Trait_;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * @implements Rule<Stmt>
 */
readonly class MultiLineDeclarationDocblockRule implements Rule
{
    public const string IDENTIFIER = 'llfunnel.multiLineDeclarationDocblock';

    public const string TIP = 'Rewrite the single-line /** ... */ docblock across multiple lines with /** on its own line, '
        . 'each line prefixed with *, and */ on its own line.';

    public function getNodeType(): string
    {
        return Stmt::class;
    }

    /**
     * {@inheritDoc}
     *
     * @return list<IdentifierRuleError>
     */
    public function processNode(Node $node, Scope $scope): array
    {
        if ($node instanceof ClassLike === false && $node instanceof ClassMethod === false && $node instanceof Function_ === false) {
            return [];
        }

        $docComment = $node->getDocComment();
        if ($docComment === null || $docComment->getStartLine() !== $docComment->getEndLine()) {
            return [];
        }

        return [
            RuleErrorBuilder::message(sprintf(
                'Single-line docblock on %s is not allowed; use the multi-line /** ... */ form.',
                $this->describeDeclaration($node),
            ))
                ->line($docComment->getStartLine())
                ->identifier(self::IDENTIFIER)
                ->tip(self::TIP)
                ->build(),
        ];
    }

    private function describeDeclaration(ClassLike|ClassMethod|Function_ $node): string
    {
        if ($node instanceof ClassMethod) {
            return sprintf('method %s()', $node->name->name);
        }

        if ($node instanceof Function_) {
            return sprintf('function %s()', $node->name->name);
        }

        if ($node instanceof Class_ && $node->isAnonymous()) {
            return 'anonymous class';
        }

        $name = $node->name?->name;
        if ($name === null) {
            return 'anonymous class';
        }

        $kind = match (true) {
            $node instanceof Interface_ => 'interface',
            $node instanceof Trait_     => 'trait',
            $node instanceof Enum_      => 'enum',
            default                     => 'class',
        };

        return sprintf('%s %s', $kind, $name);
    }
}
