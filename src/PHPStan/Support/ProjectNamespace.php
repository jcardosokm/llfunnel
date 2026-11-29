<?php

declare(strict_types=1);

namespace Llfunnel\PHPStan\Support;

readonly class ProjectNamespace
{
    private string $rootNamespace;

    private ?string $testNamespace;

    public function __construct(string $rootNamespace, ?string $testNamespace = null)
    {
        $this->rootNamespace = trim($rootNamespace, '\\');
        $this->testNamespace = $testNamespace === null ? null : trim($testNamespace, '\\');
    }

    public function rootNamespace(): string
    {
        return $this->rootNamespace;
    }

    public function testNamespace(): ?string
    {
        return $this->testNamespace;
    }

    public function isProductionNamespace(?string $namespace): bool
    {
        if ($namespace === null || self::isWithin($namespace, $this->rootNamespace) === false) {
            return false;
        }

        return $this->isTestNamespace($namespace) === false;
    }

    public function isTestNamespace(?string $namespace): bool
    {
        if ($namespace === null || $this->testNamespace === null) {
            return false;
        }

        return self::isWithin($namespace, $this->testNamespace);
    }

    public function relativeNamespace(string $namespace): ?string
    {
        if ($namespace === $this->rootNamespace) {
            return '';
        }

        if (str_starts_with($namespace, $this->rootNamespace . '\\') === false) {
            return null;
        }

        return substr($namespace, strlen($this->rootNamespace) + 1);
    }

    public static function isWithin(string $namespace, string $parent): bool
    {
        return $namespace === $parent || str_starts_with($namespace, $parent . '\\');
    }
}
