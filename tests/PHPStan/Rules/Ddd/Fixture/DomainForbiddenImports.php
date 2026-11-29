<?php

declare(strict_types=1);

namespace Acme\Order\Domain\Entity;

use ApiPlatform\Metadata\ApiProperty;
use Doctrine\ORM\Mapping as ORM;
use Acme\Clinic\Infrastructure\Doctrine\Repository\ClinicRepository;
use Acme\Order\Infrastructure\Doctrine\Repository\OrderRepository;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\KernelEvents;

#[ORM\Entity(repositoryClass: OrderRepository::class)]
class DomainForbiddenImports
{
    public function useImports(ApiProperty $property, ClinicRepository $repository, Request $request, KernelEvents $events, File $file): bool
    {
        return $property !== null && $repository !== null && $request !== null && $events !== null && $file !== null;
    }
}
