<?php

declare(strict_types=1);

namespace Acme\Order\Application;

final class AnonymousClassHolder
{
    public function make(): object
    {
        return new class {
        };
    }
}
