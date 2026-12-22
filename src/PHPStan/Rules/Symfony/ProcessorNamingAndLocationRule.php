<?php

declare(strict_types=1);

namespace Llfunnel\PHPStan\Rules\Symfony;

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
readonly class ProcessorNamingAndLocationRule implements Rule
{
    public const string IDENTIFIER = 'llfunnel.processorNamingAndLocation';

    public const string MISSING_SUFFIX_TIP = 'Rename the class to {Verb}{Thing}%s, or move it out of the processor namespace '
        . 'when it only maps a payload.';

    public const string MISPLACED_TIP = 'Move the class into a configured processor namespace and update its namespace to match.';

    public const string VERB_TIP = 'Rename it {Verb}{Thing}%s, or add the verb to '
        . 'llfunnel.symfony.processorActionVerbs when it is genuinely new to the codebase;'
        . ' keep the list alphabetically sorted.';

    /**
     * @param list<string> $suffixes
     * @param list<string> $namespaces
     * @param list<string> $crudPrefixes
     * @param list<string> $actionVerbs
     */
    public function __construct(
        private ProjectNamespace $projectNamespace,
        private array $suffixes,
        private array $namespaces,
        private array $crudPrefixes,
        private array $actionVerbs,
        private string $resourceNamespace,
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
        $namespace       = $scope->getNamespace();
        $className       = $classReflection->getName();

        if ($classReflection->isAnonymous() || $namespace === null || count($this->suffixes) === 0 || count($this->namespaces) === 0) {
            return [];
        }

        $separatorPosition = strrpos($className, '\\');
        if ($separatorPosition === false) {
            return [];
        }

        if ($this->projectNamespace->isProductionNamespace($namespace) === false) {
            return [];
        }

        $shortName          = substr($className, $separatorPosition + 1);
        $processorNamespace = $this->matchingNamespace($namespace);

        if ($processorNamespace !== null) {
            return $this->errorsInProcessorNamespace($shortName, $processorNamespace);
        }

        if ($this->isUnderResourceNamespace($namespace) === false || $this->matchesSuffix($shortName) === false) {
            return [];
        }

        return [
            RuleErrorBuilder::message(sprintf(
                'Processor %s must live in %s; move it there and update its namespace.',
                $shortName,
                $this->namespaces[0],
            ))
                ->identifier(self::IDENTIFIER)
                ->tip(self::MISPLACED_TIP)
                ->build(),
        ];
    }

    /**
     * @return list<IdentifierRuleError>
     */
    private function errorsInProcessorNamespace(string $shortName, string $processorNamespace): array
    {
        if ($this->matchesSuffix($shortName) === false) {
            return [
                RuleErrorBuilder::message(sprintf(
                    'Class %s is in %s but does not end in %s; rename it {Verb}{Thing}%s or move it out of that folder.',
                    $shortName,
                    $processorNamespace,
                    implode(' or ', $this->suffixes),
                    $this->suffixes[0],
                ))
                    ->identifier(self::IDENTIFIER)
                    ->tip(sprintf(self::MISSING_SUFFIX_TIP, $this->suffixes[0]))
                    ->build(),
            ];
        }

        if ($this->startsWithAllowedPrefix($shortName)) {
            return [];
        }

        return [
            RuleErrorBuilder::message(sprintf(
                'Processor %s must start with %s, or an allowlisted verb;'
                . ' rename it {Verb}{Thing}%s or add the verb to the configured allowlist deliberately.',
                $shortName,
                implode(', ', $this->crudPrefixes),
                $this->suffixes[0],
            ))
                ->identifier(self::IDENTIFIER)
                ->tip(sprintf(self::VERB_TIP, $this->suffixes[0]))
                ->build(),
        ];
    }

    private function matchingNamespace(string $namespace): ?string
    {
        foreach ($this->namespaces as $configuredNamespace) {
            $configuredNamespace = trim($configuredNamespace, '\\');
            if ($configuredNamespace === '') {
                continue;
            }

            if ($namespace === $configuredNamespace || str_ends_with($namespace, '\\' . $configuredNamespace)) {
                return $configuredNamespace;
            }
        }

        return null;
    }

    private function isUnderResourceNamespace(string $namespace): bool
    {
        $resourceNamespace = trim($this->resourceNamespace, '\\');
        if ($resourceNamespace === '') {
            return false;
        }

        return $namespace === $resourceNamespace
            || str_starts_with($namespace, $resourceNamespace . '\\')
            || str_ends_with($namespace, '\\' . $resourceNamespace)
            || str_contains($namespace, '\\' . $resourceNamespace . '\\');
    }

    private function matchesSuffix(string $shortName): bool
    {
        return array_any(
            $this->suffixes,
            static fn(string $suffix): bool => $suffix !== '' && str_ends_with($shortName, $suffix),
        );
    }

    private function startsWithAllowedPrefix(string $shortName): bool
    {
        foreach ($this->suffixes as $suffix) {
            if ($suffix === '' || str_ends_with($shortName, $suffix) === false) {
                continue;
            }

            $stem = substr($shortName, 0, -strlen($suffix));

            foreach ([...$this->crudPrefixes, ...$this->actionVerbs] as $prefix) {
                if (str_starts_with($stem, $prefix) === false) {
                    continue;
                }

                $remainder = substr($stem, strlen($prefix));
                if ($remainder === '' || ctype_upper($remainder[0])) {
                    return true;
                }
            }
        }

        return false;
    }
}
