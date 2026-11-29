<?php

declare(strict_types=1);

namespace Llfunnel\PHPStan\Rules\Core;

use PhpParser\Node;
use PhpParser\Node\Expr\BooleanNot;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * @implements Rule<BooleanNot>
 */
readonly class ExplicitNegationRule implements Rule
{
    public const string IDENTIFIER = 'llfunnel.explicitNegation';

    public const string MESSAGE = 'Negating with ! is not allowed; use an explicit === false or === null comparison instead.';

    public const string TIP = 'Replace !$expr with $expr === false or $expr === null; '
        . 'replace !$x instanceof Foo with $x === null for null checks or $x instanceof Foo === false.';

    public function getNodeType(): string
    {
        return BooleanNot::class;
    }

    /**
     * {@inheritDoc}
     *
     * @return list<IdentifierRuleError>
     */
    public function processNode(Node $node, Scope $scope): array
    {
        return [
            RuleErrorBuilder::message(self::MESSAGE)
                ->identifier(self::IDENTIFIER)
                ->tip(self::TIP)
                ->build(),
        ];
    }
}
