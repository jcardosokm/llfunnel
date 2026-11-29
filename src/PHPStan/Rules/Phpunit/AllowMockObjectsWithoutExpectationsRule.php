<?php

declare(strict_types=1);

namespace Llfunnel\PHPStan\Rules\Phpunit;

use PhpParser\Node;
use PhpParser\Node\Attribute;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * @implements Rule<Attribute>
 */
readonly class AllowMockObjectsWithoutExpectationsRule implements Rule
{
    public const string IDENTIFIER = 'llfunnel.allowMockObjectsWithoutExpectations';

    public const string TIP = 'Expect the calls the test relies on with ->expects(...), or drop the attribute and '
        . 'mock only the collaborators the test actually asserts on.';

    /**
     * @param list<string> $forbiddenAttributes
     */
    public function __construct(private array $forbiddenAttributes)
    {
    }

    public function getNodeType(): string
    {
        return Attribute::class;
    }

    /**
     * {@inheritDoc}
     *
     * @return list<IdentifierRuleError>
     */
    public function processNode(Node $node, Scope $scope): array
    {
        $name = $scope->resolveName($node->name);

        foreach ($this->forbiddenAttributes as $attribute) {
            if ($name !== ltrim($attribute, '\\')) {
                continue;
            }

            return [
                RuleErrorBuilder::message(sprintf(
                    '#[%s] is not allowed; give the mock an expectation or drop the attribute and mock only what '
                    . 'the test asserts on.',
                    $node->name->getLast(),
                ))
                    ->identifier(self::IDENTIFIER)
                    ->tip(self::TIP)
                    ->build(),
            ];
        }

        return [];
    }
}
