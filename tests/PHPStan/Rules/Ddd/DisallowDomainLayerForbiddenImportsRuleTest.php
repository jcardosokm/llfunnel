<?php

declare(strict_types=1);

namespace Llfunnel\Tests\PHPStan\Rules\Ddd;

use Llfunnel\PHPStan\Rules\Ddd\AllowedRepositoryResolver;
use Llfunnel\PHPStan\Rules\Ddd\DisallowDomainLayerForbiddenImportsRule;
use Llfunnel\PHPStan\Rules\Ddd\DomainLayerImportValidator;
use Llfunnel\PHPStan\Support\ProjectNamespace;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\CoversClass;

/**
 * @extends RuleTestCase<DisallowDomainLayerForbiddenImportsRule>
 */
#[CoversClass(DisallowDomainLayerForbiddenImportsRule::class)]
class DisallowDomainLayerForbiddenImportsRuleTest extends RuleTestCase
{
    public function testRuleFlagsForbiddenImportsInDomainLayer(): void
    {
        $this->analyse([__DIR__ . '/Fixture/DomainForbiddenImports.php'], [
            [
                'Domain layer must not import "ApiPlatform\Metadata\ApiProperty"; '
                . 'move the framework concern to Infrastructure or hide it behind a Domain interface.',
                7,
                DisallowDomainLayerForbiddenImportsRule::DOMAIN_TIP,
            ],
            [
                'Domain layer must not import "Acme\Clinic\Infrastructure\Doctrine\Repository\ClinicRepository"; '
                . 'move it behind a Domain interface or into Infrastructure.',
                9,
                DisallowDomainLayerForbiddenImportsRule::DOMAIN_TIP,
            ],
            [
                'Domain layer must not import "Symfony\Component\HttpFoundation\File\File"; '
                . 'move the framework concern to Infrastructure or hide it behind a Domain interface.',
                11,
                DisallowDomainLayerForbiddenImportsRule::DOMAIN_TIP,
            ],
            [
                'Domain layer must not import "Symfony\Component\HttpFoundation\Request"; '
                . 'move the framework concern to Infrastructure or hide it behind a Domain interface.',
                12,
                DisallowDomainLayerForbiddenImportsRule::DOMAIN_TIP,
            ],
            [
                'Domain layer must not import "Symfony\Component\HttpKernel\KernelEvents"; '
                . 'move the framework concern to Infrastructure or hide it behind a Domain interface.',
                13,
                DisallowDomainLayerForbiddenImportsRule::DOMAIN_TIP,
            ],
        ]);
    }

    public function testRuleFlagsForbiddenImportsInApplicationLayer(): void
    {
        $this->analyse([__DIR__ . '/Fixture/ApplicationForbiddenImports.php'], [
            [
                'Application layer must not import "ApiPlatform\Metadata\Get"; '
                . 'move the framework concern into Infrastructure.',
                7,
                DisallowDomainLayerForbiddenImportsRule::APPLICATION_TIP,
            ],
        ]);
    }

    public function testRuleAllowsTheEntityOwnRepositoryAndCleanImports(): void
    {
        $this->analyse([
            __DIR__ . '/Fixture/DomainCleanImports.php',
            __DIR__ . '/Fixture/ApplicationCleanImports.php',
        ], []);
    }

    public function testRuleRequiresTheEntityAttributeForInfrastructureImports(): void
    {
        $this->analyse([__DIR__ . '/Fixture/DomainMissingEntityAttribute.php'], [
            [
                'Domain layer must not import "Acme\Clinic\Infrastructure\Doctrine\Repository\ClinicRepository"; '
                . 'move it behind a Domain interface or into Infrastructure.',
                7,
                DisallowDomainLayerForbiddenImportsRule::DOMAIN_TIP,
            ],
        ]);
    }

    public function testRuleRejectsTheRepositoryBaseClass(): void
    {
        $this->analyse([__DIR__ . '/Fixture/DomainRepositoryBaseClass.php'], [
            [
                'Domain layer must not import "Acme\Shared\Infrastructure\Doctrine\Repository\ServiceEntityRepository"; '
                . 'move it behind a Domain interface or into Infrastructure.',
                7,
                DisallowDomainLayerForbiddenImportsRule::DOMAIN_TIP,
            ],
        ]);
    }

    public function testRuleExemptsConfiguredNamespaces(): void
    {
        $this->analyse([__DIR__ . '/Fixture/SecurityExempt.php'], []);
    }

    public function testRuleSkipsTestsAndNamespacesOutsideTheRoot(): void
    {
        $this->analyse([
            __DIR__ . '/Fixture/TestsForbiddenImports.php',
            __DIR__ . '/Fixture/ExternalForbiddenImports.php',
        ], []);
    }

    public function testRuleFlagsForbiddenGroupUses(): void
    {
        $this->analyse([__DIR__ . '/Fixture/DomainGroupUse.php'], [
            [
                'Domain layer must not import "Acme\Clinic\Infrastructure\Doctrine\Repository\ClinicRepository"; '
                . 'move it behind a Domain interface or into Infrastructure.',
                7,
                DisallowDomainLayerForbiddenImportsRule::DOMAIN_TIP,
            ],
        ]);
    }

    protected function getRule(): Rule
    {
        return new DisallowDomainLayerForbiddenImportsRule(
            new ProjectNamespace('Acme', 'Acme\\Tests'),
            new AllowedRepositoryResolver('Acme\\Shared\\Infrastructure\\Doctrine\\Repository\\ServiceEntityRepository'),
            new DomainLayerImportValidator(
                ['ApiPlatform', 'Symfony\\Component\\HttpFoundation', 'Symfony\\Component\\HttpKernel'],
                ['ApiPlatform'],
                'Infrastructure',
            ),
            ['application' => 'Application', 'domain' => 'Domain', 'infrastructure' => 'Infrastructure'],
            ['Acme\\Security'],
        );
    }
}
