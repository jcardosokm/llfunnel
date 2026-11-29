<?php

declare(strict_types=1);

namespace Llfunnel\PHPStan\Rules\Core;

use PhpParser\Node;
use PhpParser\Node\Stmt;
use PhpParser\Node\Stmt\ClassLike;
use PhpParser\Node\Stmt\ClassMethod;
use PhpParser\Node\Stmt\Function_;
use PhpParser\Node\Stmt\Property;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * @implements Rule<Stmt>
 */
readonly class NoPhpmdSuppressionRule implements Rule
{
    public const string IDENTIFIER = 'llfunnel.noPhpmdSuppression';

    public const string MESSAGE = 'PHPMD @SuppressWarnings is not allowed; remove it and fix the finding it hides.';

    public const string TIP = 'Remove @SuppressWarnings("PHPMD...") from the docblock and fix the underlying PHPMD finding; '
        . 'only the cases the project recipe allows may go into its PHPMD baseline.';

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
        if ($node instanceof ClassLike === false
            && $node instanceof ClassMethod === false
            && $node instanceof Function_ === false
            && $node instanceof Property === false
        ) {
            return [];
        }

        $docComment = $node->getDocComment();
        if ($docComment === null) {
            return [];
        }

        if (preg_match('/@SuppressWarnings\s*\([^)]*PHPMD/', $docComment->getText()) !== 1) {
            return [];
        }

        return [
            RuleErrorBuilder::message(self::MESSAGE)
                ->identifier(self::IDENTIFIER)
                ->tip(self::TIP)
                ->build(),
        ];
    }
}
