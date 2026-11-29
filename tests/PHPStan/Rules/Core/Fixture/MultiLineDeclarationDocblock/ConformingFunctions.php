<?php

declare(strict_types=1);

namespace Llfunnel\Tests\PHPStan\Rules\Core\Fixture\MultiLineDeclarationDocblock;

/**
 * @return list<string>
 */
function conformingFunction(): array
{
    return [];
}

function functionWithoutDocblock(): void
{
    // Intentionally empty fixture function.
}
