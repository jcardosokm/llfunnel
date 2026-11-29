<?php

declare(strict_types=1);

namespace ApiPlatform\State;

use ApiPlatform\Metadata\Operation;

/**
 * @template TIn
 * @template TOut
 */
interface ProcessorInterface
{
    /**
     * @param array<string, mixed> $uriVariables
     * @param array<string, mixed> $context
     *
     * @return TOut
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): mixed;
}
