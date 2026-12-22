<?php

declare(strict_types=1);

namespace Llfunnel\PHPStan\Rules\Symfony;

use Llfunnel\PHPStan\Support\ProjectNamespace;
use PhpParser\Node;
use PhpParser\Node\Stmt\Class_;
use PHPStan\Analyser\Scope;
use PHPStan\Node\InClassNode;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * @implements Rule<InClassNode>
 */
readonly class ProviderNamingAndLocationRule implements Rule
{
    public const string IDENTIFIER = 'llfunnel.providerNamingAndLocation';

    public const string MISSING_SUFFIX_TIP = 'Rename the class and its file so the name ends in %s. The directory and namespace stay.';

    public const string MISPLACED_TIP = 'Move the file into the configured provider namespace directory and update its namespace.';

    /**
     * @param list<string> $suffixes
     * @param list<string> $namespaces
     */
    public function __construct(
        private ProjectNamespace $projectNamespace,
        private array $suffixes,
        private array $namespaces,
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
        $originalNode    = $node->getOriginalNode();
        $namespace       = $scope->getNamespace();

        if ($classReflection->isAnonymous()
            || $originalNode instanceof Class_ === false
            || $namespace === null
            || count($this->suffixes) === 0
            || count($this->namespaces) === 0
            || $this->projectNamespace->isProductionNamespace($namespace) === false
        ) {
            return [];
        }

        $className         = $classReflection->getName();
        $shortName         = $classReflection->getNativeReflection()->getShortName();
        $providerNamespace = $this->matchingNamespace($namespace);

        if ($providerNamespace !== null && $this->matchesSuffix($shortName) === false) {
            return [
                RuleErrorBuilder::message(sprintf(
                    '%s is in the %s namespace but its name does not end in %s: rename it to %s%s.',
                    $className,
                    $providerNamespace,
                    implode(' or ', $this->suffixes),
                    $shortName,
                    $this->suffixes[0],
                ))
                    ->identifier(self::IDENTIFIER)
                    ->tip(sprintf(self::MISSING_SUFFIX_TIP, $this->suffixes[0]))
                    ->build(),
            ];
        }

        if ($providerNamespace === null
            && $this->isUnderResourceNamespace($namespace)
            && $this->matchesSuffix($shortName)
        ) {
            return [
                RuleErrorBuilder::message(sprintf(
                    '%s is a provider under %s outside %s: move it to %s.',
                    $className,
                    trim($this->resourceNamespace, '\\'),
                    $this->namespaces[0],
                    $this->destination($namespace, $shortName),
                ))
                    ->identifier(self::IDENTIFIER)
                    ->tip(self::MISPLACED_TIP)
                    ->build(),
            ];
        }

        return [];
    }

    private function destination(string $namespace, string $shortName): string
    {
        $resourceNamespace = trim($this->resourceNamespace, '\\');
        $position          = $resourceNamespace === '' ? false : strpos($namespace, '\\' . $resourceNamespace);
        $prefix            = $position === false ? '' : substr($namespace, 0, $position);
        $prefix            = $prefix === '' ? '' : $prefix . '\\';

        return $prefix . trim($this->namespaces[0], '\\') . '\\' . $shortName;
    }

    private function matchingNamespace(string $namespace): ?string
    {
        foreach ($this->namespaces as $configuredNamespace) {
            $configuredNamespace = trim($configuredNamespace, '\\');
            if ($configuredNamespace === '') {
                continue;
            }

            if ($this->inNamespacePath($namespace, $configuredNamespace)) {
                return $configuredNamespace;
            }
        }

        return null;
    }

    private function isUnderResourceNamespace(string $namespace): bool
    {
        $resourceNamespace = trim($this->resourceNamespace, '\\');

        return $resourceNamespace !== '' && $this->inNamespacePath($namespace, $resourceNamespace);
    }

    private function matchesSuffix(string $shortName): bool
    {
        return array_any(
            $this->suffixes,
            static fn(string $suffix): bool => $suffix !== '' && str_ends_with($shortName, $suffix),
        );
    }

    private function inNamespacePath(string $namespace, string $path): bool
    {
        return preg_match('/(?:^|\\\\)' . preg_quote($path, '/') . '(?:\\\\|$)/', $namespace) === 1;
    }
}
