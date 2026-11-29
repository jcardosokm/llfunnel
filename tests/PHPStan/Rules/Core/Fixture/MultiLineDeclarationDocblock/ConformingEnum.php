<?php

declare(strict_types=1);

namespace Llfunnel\Tests\PHPStan\Rules\Core\Fixture\MultiLineDeclarationDocblock;

/**
 * Conforming enum with multi-line docblock.
 */
enum ConformingEnum: string
{
    /** Allowed single-line enum case docblock. */
    case FIRST = 'first';
}
