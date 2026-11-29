<?php

declare(strict_types=1);

namespace Llfunnel\Tests\PHPStan\Rules\Symfony\Fixture\KernelPhpConfigOnly;

use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\Routing\Loader\Configurator\RoutingConfigurator;

class NonKernelImportFixture
{
    public function configure(ContainerConfigurator $container, RoutingConfigurator $routes): void
    {
        $container->import('../config/{packages}/*.yaml');
        $routes->import('../../src/Order/Infrastructure/ApiPlatform/', 'attribute');
    }

    public function import(string $path): int
    {
        return strlen($path);
    }
}
