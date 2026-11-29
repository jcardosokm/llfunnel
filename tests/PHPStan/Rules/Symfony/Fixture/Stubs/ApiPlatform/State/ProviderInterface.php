<?php

declare(strict_types=1);

namespace ApiPlatform\State;

use ApiPlatform\Metadata\Operation;

/**
 * @template T of object
 */
interface ProviderInterface
{
    /**
     * @param array<string, mixed> $uriVariables
     * @param array<string, mixed> $context
     *
     * @return T|array<T>
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): object|array|null;
}
