<?php

declare(strict_types=1);

namespace Acme\Tests\Unit\Order\Domain\Entity;

use ApiPlatform\Metadata\ApiProperty;
use Symfony\Component\HttpFoundation\Request;

class TestsForbiddenImports
{
    public function useImports(ApiProperty $property, Request $request): bool
    {
        return $property !== null && $request !== null;
    }
}
