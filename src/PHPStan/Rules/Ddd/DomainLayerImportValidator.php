<?php

declare(strict_types=1);

namespace Llfunnel\PHPStan\Rules\Ddd;

readonly class DomainLayerImportValidator
{
    /**
     * @param list<string> $forbiddenDomainPrefixes
     * @param list<string> $forbiddenApplicationPrefixes
     */
    public function __construct(
        private array $forbiddenDomainPrefixes,
        private array $forbiddenApplicationPrefixes,
        private string $infrastructureLayer,
    ) {
    }

    /**
     * @param list<string> $allowedRepositories
     */
    public function validate(string $importedClass, bool $isDomain, array $allowedRepositories): ?string
    {
        if ($isDomain) {
            return $this->validateDomainImport($importedClass, $allowedRepositories);
        }

        return $this->validateApplicationImport($importedClass);
    }

    /**
     * @param list<string> $allowedRepositories
     */
    private function validateDomainImport(string $importedClass, array $allowedRepositories): ?string
    {
        foreach ($this->forbiddenDomainPrefixes as $prefix) {
            if ($this->matchesPrefix($importedClass, $prefix)) {
                return sprintf(
                    'Domain layer must not import "%s"; move the framework concern to Infrastructure or hide it behind a Domain interface.',
                    $importedClass,
                );
            }
        }

        if ($this->isInfrastructureClass($importedClass) && in_array($importedClass, $allowedRepositories, true) === false) {
            return sprintf(
                'Domain layer must not import "%s"; move it behind a Domain interface or into Infrastructure.',
                $importedClass,
            );
        }

        return null;
    }

    private function validateApplicationImport(string $importedClass): ?string
    {
        foreach ($this->forbiddenApplicationPrefixes as $prefix) {
            if ($this->matchesPrefix($importedClass, $prefix)) {
                return sprintf(
                    'Application layer must not import "%s"; move the framework concern into Infrastructure.',
                    $importedClass,
                );
            }
        }

        return null;
    }

    private function matchesPrefix(string $importedClass, string $prefix): bool
    {
        $prefix = trim($prefix, '\\');
        if ($prefix === '') {
            return false;
        }

        return $importedClass === $prefix || str_starts_with($importedClass, $prefix . '\\');
    }

    private function isInfrastructureClass(string $importedClass): bool
    {
        $layer = trim($this->infrastructureLayer, '\\');
        if ($layer === '') {
            return false;
        }

        return str_starts_with($importedClass, $layer . '\\') || str_contains($importedClass, '\\' . $layer . '\\');
    }
}
