<?php

declare(strict_types=1);

namespace Llfunnel\PHPStan\Rules\Core;

use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\BinaryOp;
use PhpParser\Node\Expr\BinaryOp\Equal;
use PhpParser\Node\Expr\BinaryOp\Identical;
use PhpParser\Node\Expr\BinaryOp\NotEqual;
use PhpParser\Node\Expr\BinaryOp\NotIdentical;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * @implements Rule<BinaryOp>
 */
readonly class NoEmptyArrayComparisonRule implements Rule
{
    public const string IDENTIFIER = 'llfunnel.noEmptyArrayComparison';

    public const string EMPTY_MESSAGE = 'Comparing to an empty array is not allowed; use count() === 0 instead.';

    public const string NON_EMPTY_MESSAGE = 'Comparing to an empty array is not allowed; use count() !== 0 instead.';

    public const string TIP = 'Replace an empty-array comparison with count($x) === 0, or count($x) !== 0 when negated; '
        . 'for == and != narrow the value to an array first.';

    public function getNodeType(): string
    {
        return BinaryOp::class;
    }

    /**
     * {@inheritDoc}
     *
     * @return list<IdentifierRuleError>
     */
    public function processNode(Node $node, Scope $scope): array
    {
        if ($node instanceof Identical || $node instanceof Equal) {
            $message = self::EMPTY_MESSAGE;
        } elseif ($node instanceof NotIdentical || $node instanceof NotEqual) {
            $message = self::NON_EMPTY_MESSAGE;
        } else {
            return [];
        }

        if ($this->isEmptyArrayLiteral($node->left) === false && $this->isEmptyArrayLiteral($node->right) === false) {
            return [];
        }

        return [
            RuleErrorBuilder::message($message)
                ->identifier(self::IDENTIFIER)
                ->tip(self::TIP)
                ->build(),
        ];
    }

    private function isEmptyArrayLiteral(Expr $expr): bool
    {
        return $expr instanceof Array_ && count($expr->items) === 0;
    }
}
