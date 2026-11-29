<?php

declare(strict_types=1);

namespace Llfunnel\PHPStan\Rules\Ddd;

use Llfunnel\PHPStan\Support\ProjectNamespace;
use PhpParser\Node;
use PhpParser\Node\Stmt\GroupUse;
use PhpParser\Node\Stmt\Namespace_;
use PhpParser\Node\Stmt\Use_;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * @implements Rule<Namespace_>
 */
readonly class DisallowDomainLayerForbiddenImportsRule implements Rule
{
    public const string IDENTIFIER = 'llfunnel.disallowDomainLayerForbiddenImports';

    public const string DOMAIN_TIP = 'Keep Domain free of API Platform, HTTP and Infrastructure imports; only the entity\'s '
        . 'own repository named in #[ORM\Entity(repositoryClass:)] may be imported, and every other dependency goes behind '
        . 'a Domain interface.';

    public const string APPLICATION_TIP = 'Keep Application free of API Platform; move API Platform metadata, processors, '
        . 'providers and controllers to Infrastructure.';

    /**
     * @param array{application: string, domain: string, infrastructure: string} $layers
     * @param list<string>                                                       $exemptNamespaces
     */
    public function __construct(
        private ProjectNamespace $projectNamespace,
        private AllowedRepositoryResolver $repositoryResolver,
        private DomainLayerImportValidator $importValidator,
        private array $layers,
        private array $exemptNamespaces,
    ) {
    }

    public function getNodeType(): string
    {
        return Namespace_::class;
    }

    /**
     * {@inheritDoc}
     *
     * @return list<IdentifierRuleError>
     */
    public function processNode(Node $node, Scope $scope): array
    {
        if ($node->name === null) {
            return [];
        }

        $namespace = $node->name->toString();
        if ($this->projectNamespace->isProductionNamespace($namespace) === false || $this->isExempt($namespace)) {
            return [];
        }

        $layer = $this->detectLayer($namespace);
        if ($layer === null) {
            return [];
        }

        $isDomain            = $layer === 'domain';
        $allowedRepositories = $isDomain ? $this->repositoryResolver->resolve($node) : [];
        $errors              = [];

        foreach ($node->stmts as $stmt) {
            if ($stmt instanceof Use_ === false && $stmt instanceof GroupUse === false) {
                continue;
            }

            $prefix = $stmt instanceof GroupUse ? $stmt->prefix->toString() . '\\' : '';

            foreach ($stmt->uses as $useItem) {
                $importedClass = ltrim($prefix . $useItem->name->toString(), '\\');
                $message       = $this->importValidator->validate($importedClass, $isDomain, $allowedRepositories);
                if ($message === null) {
                    continue;
                }

                $errors[] = RuleErrorBuilder::message($message)
                    ->line($stmt->getStartLine())
                    ->identifier(self::IDENTIFIER)
                    ->tip($isDomain ? self::DOMAIN_TIP : self::APPLICATION_TIP)
                    ->build();
            }
        }

        return $errors;
    }

    private function isExempt(string $namespace): bool
    {
        foreach ($this->exemptNamespaces as $exemptNamespace) {
            $exemptNamespace = trim($exemptNamespace, '\\');
            if ($exemptNamespace !== '' && ProjectNamespace::isWithin($namespace, $exemptNamespace)) {
                return true;
            }
        }

        return false;
    }

    private function detectLayer(string $namespace): ?string
    {
        $relativeNamespace = $this->projectNamespace->relativeNamespace($namespace);
        if ($relativeNamespace === null) {
            return null;
        }

        $segments = explode('\\', $relativeNamespace);

        if (in_array($this->layers['domain'], $segments, true)) {
            return 'domain';
        }

        if (in_array($this->layers['application'], $segments, true)) {
            return 'application';
        }

        return null;
    }
}
