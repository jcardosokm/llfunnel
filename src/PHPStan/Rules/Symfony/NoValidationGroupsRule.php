<?php

declare(strict_types=1);

namespace Llfunnel\PHPStan\Rules\Symfony;

use Llfunnel\PHPStan\Support\ProjectNamespace;
use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Attribute;
use PhpParser\Node\Identifier;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * @implements Rule<Attribute>
 */
readonly class NoValidationGroupsRule implements Rule
{
    public const string IDENTIFIER = 'llfunnel.noValidationGroups';

    public const string TIP = 'Remove the groups: argument from the Assert attribute and split differing '
        . 'Create/Update validation rules into separate command or request classes.';

    private const string CONSTRAINT_NAMESPACE_PREFIX = 'Symfony\\Component\\Validator\\Constraints\\';

    public function __construct(private ProjectNamespace $projectNamespace)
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
        $namespace = $scope->getNamespace();
        if ($namespace === null || $this->projectNamespace->isProductionNamespace($namespace) === false) {
            return [];
        }

        $resolvedName = $scope->resolveName($node->name);
        if (str_starts_with($resolvedName, self::CONSTRAINT_NAMESPACE_PREFIX) === false) {
            return [];
        }

        if ($this->hasGroupsArgument($node) === false) {
            return [];
        }

        return [
            RuleErrorBuilder::message(sprintf(
                'Validation attribute %s must not use the groups: argument; express Create/Update differences as separate commands.',
                $resolvedName,
            ))
                ->identifier(self::IDENTIFIER)
                ->tip(self::TIP)
                ->build(),
        ];
    }

    private function hasGroupsArgument(Attribute $node): bool
    {
        return array_any(
            $node->args,
            static fn(Arg $arg): bool => $arg->name instanceof Identifier && $arg->name->name === 'groups',
        );
    }
}
