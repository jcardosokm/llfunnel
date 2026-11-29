<?php

declare(strict_types=1);

namespace Llfunnel\Tests\PHPStan\Rules\Core\Fixture\NoPhpmdSuppression;

class ConformingDeclarations
{
    private string $label = '';

    /**
     * @SuppressWarnings("unused")
     */
    public function nonPhpmdSuppression(): string
    {
        /* @SuppressWarnings("PHPMD.UnusedFormalParameter") */
        // @SuppressWarnings("PHPMD.UnusedFormalParameter")
        return $this->label;
    }
}

function conformingFunction(string $value): string
{
    return $value;
}
