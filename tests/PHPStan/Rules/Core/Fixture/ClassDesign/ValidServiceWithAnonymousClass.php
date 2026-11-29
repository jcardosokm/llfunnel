<?php

declare(strict_types=1);

namespace Acme\Order\Application\Service;

class ValidServiceWithAnonymousClass
{
    public function make(): object
    {
        return new class {
        };
    }
}
