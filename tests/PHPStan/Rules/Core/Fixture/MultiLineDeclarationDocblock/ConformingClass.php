<?php

declare(strict_types=1);

namespace Llfunnel\Tests\PHPStan\Rules\Core\Fixture\MultiLineDeclarationDocblock;

/**
 * Conforming class with multi-line declaration docblocks and allowed single-line property docblocks.
 */
final class ConformingClass
{
    /** Allowed single-line constant docblock. */
    private const string DEFAULT_LABEL = 'default';

    /** @var list<string> */
    private array $items = [];

    public function __construct(/** @var list<string> */ private readonly array $tags = [])
    {
    }

    /**
     * @return list<string>
     */
    public function getItems(): array
    {
        /** @var list<string> $merged */
        $merged = [...$this->items, ...$this->tags];

        return $merged;
    }

    /* Regular single-line block comment, not a docblock. */
    public function getLabel(): string
    {
        return self::DEFAULT_LABEL;
    }
}
