<?php

declare(strict_types=1);

namespace Acme\Catalog\Infrastructure\ApiPlatform\State\Provider;

final class NonStateClass
{
    public function provide(): object|null
    {
        return null;
    }

    public function process(mixed $data): mixed
    {
        return $data;
    }
}
