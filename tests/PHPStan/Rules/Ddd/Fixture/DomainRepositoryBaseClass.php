<?php

declare(strict_types=1);

namespace Acme\Order\Domain\Entity;

use Acme\Shared\Infrastructure\Doctrine\Repository\ServiceEntityRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ServiceEntityRepository::class)]
class DomainRepositoryBaseClass
{
    public function useImports(ServiceEntityRepository $repository): ServiceEntityRepository
    {
        return $repository;
    }
}
