<?php

declare(strict_types=1);

namespace Acme\Order\Application\Service;

use Acme\Order\Domain\Entity\Order;
use Acme\Shared\Application\Bus\CommandBus;

class ApplicationCleanImports
{
    public function useImports(Order $order, CommandBus $commandBus): CommandBus
    {
        $commandBus->dispatch($order);

        return $commandBus;
    }
}
