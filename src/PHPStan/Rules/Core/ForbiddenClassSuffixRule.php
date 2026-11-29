<?php

declare(strict_types=1);

namespace Llfunnel\PHPStan\Rules\Core;

use Llfunnel\PHPStan\Support\ProjectNamespace;
use PhpParser\Node;
use PHPStan\Analyser\Scope;
use PHPStan\Node\InClassNode;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * @implements Rule<InClassNode>
 */
readonly class ForbiddenClassSuffixRule implements Rule
{
    public const string IDENTIFIER = 'llfunnel.forbiddenClassSuffix';

    public const string TIP = 'Rename the class after its concrete role (for example, *Resolver, *Applier, *Builder, '
        . '*Factory, *Normalizer, or a focused *Service) and split unrelated responsibilities into separate collaborators.';

    /**
     * @param list<string> $forbiddenSuffixes
     */
    public function __construct(
        private ProjectNamespace $projectNamespace,
        private array $forbiddenSuffixes,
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
        $classReflection = $node->getClassReflection();
        if ($classReflection->isAnonymous() || $this->projectNamespace->isProductionNamespace($scope->getNamespace()) === false) {
            return [];
        }

        $fullName      = $classReflection->getName();
        $lastSeparator = strrpos($fullName, '\\');
        $shortName     = $lastSeparator === false ? $fullName : substr($fullName, $lastSeparator + 1);

        foreach ($this->forbiddenSuffixes as $suffix) {
            if (str_ends_with($shortName, $suffix) === false) {
                continue;
            }

            return [
                RuleErrorBuilder::message(sprintf(
                    'Class %s ends with forbidden suffix %s (%s); rename it after its specific responsibility.',
                    $fullName,
                    $suffix,
                    implode(', ', $this->forbiddenSuffixes),
                ))
                    ->identifier(self::IDENTIFIER)
                    ->tip(self::TIP)
                    ->build(),
            ];
        }

        return [];
    }
}
