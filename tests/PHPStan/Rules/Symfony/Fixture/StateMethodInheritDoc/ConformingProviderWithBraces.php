<?php

declare(strict_types=1);

namespace Acme\Catalog\Infrastructure\ApiPlatform\State\Provider;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;

/**
 * @implements ProviderInterface<object>
 */
final class ConformingProviderWithBraces implements ProviderInterface
{
    /**
     * {@inheritDoc}
     *
     * @param array<string, mixed> $uriVariables
     * @param array<string, mixed> $context
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): object|null
    {
        return null;
    }
}
