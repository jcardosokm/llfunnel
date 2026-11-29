<?php

declare(strict_types=1);

namespace Acme\Order\Domain\Entity;

use Acme\Order\Infrastructure\Doctrine\Repository\OrderRepository;
use Acme\Shared\Domain\ValueObject\OrderId;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: OrderRepository::class)]
class DomainCleanImports
{
    public function useImports(OrderId $orderId): OrderId
    {
        return $orderId;
    }
}
