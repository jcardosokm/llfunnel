<?php

declare(strict_types=1);

namespace Llfunnel\Tests\PHPStan\Rules\Core\Fixture\MultiLineDeclarationDocblock;

/**
 * Conforming interface with multi-line docblocks.
 */
interface ConformingInterface
{
    /**
     * @return list<string>
     */
    public function listNames(): array;
}
