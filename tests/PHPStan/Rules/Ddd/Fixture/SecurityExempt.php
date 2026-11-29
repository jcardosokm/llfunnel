<?php

declare(strict_types=1);

namespace Acme\Security\Domain\Entity;

use ApiPlatform\Metadata\ApiProperty;
use Acme\Security\Infrastructure\Doctrine\Repository\RolePermissionRepository;
use Symfony\Component\HttpFoundation\Request;

class SecurityExempt
{
    public function useImports(ApiProperty $property, RolePermissionRepository $repository, Request $request): bool
    {
        return $property !== null && $repository !== null && $request !== null;
    }
}
