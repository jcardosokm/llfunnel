<?php

declare(strict_types=1);

namespace Acme\Order\Application\Service;

use ApiPlatform\Metadata\Get;
use Acme\Order\Domain\Entity\Order;

class ApplicationForbiddenImports
{
    public function useImports(Get $get, Order $order): bool
    {
        return $get !== null && $order !== null;
    }
}
