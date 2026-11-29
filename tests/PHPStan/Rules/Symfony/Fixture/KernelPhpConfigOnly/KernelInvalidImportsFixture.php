<?php

declare(strict_types=1);

namespace Acme;

use Llfunnel\Tests\PHPStan\Rules\Symfony\Fixture\KernelPhpConfigOnly\NonKernelImportFixture;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\Routing\Loader\Configurator\RoutingConfigurator;

class Kernel
{
    private string $environment = 'dev';

    public function configureContainer(ContainerConfigurator $container, NonKernelImportFixture $otherImporter): void
    {
        $container->import('../config/{packages}/*.yaml');
        $container->import('../config/{packages}/' . $this->environment . '/*.yml');
        $container->import("../config/packages/{$this->environment}/*.yaml");
        $container->import('../config/{packages}/');
        $dynamicPath = '../config/packages/dev.yaml';
        $container->import($dynamicPath);
        $container->import(resource: '../config/services.yaml');
        $container->import('../config/{packages}/*.php');
        $container->import('../config/{packages}/' . $this->environment . '/*.php');
        $container->import("../config/packages/{$this->environment}/*.php");
        $otherImporter->import('../config/other.yaml');
    }

    public function configureRoutes(RoutingConfigurator $routes): void
    {
        $routes->import('../config/{routes}/*.yaml');
        $routes->import(['../config/{routes}/*.php']);
        $routes->import('../config/{routes}/' . $this->environment . '/*.php');
        $routes->import('../config/{routes}/*.php');
    }
}
