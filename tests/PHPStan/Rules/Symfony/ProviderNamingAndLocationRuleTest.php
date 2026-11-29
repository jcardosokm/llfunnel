<?php

declare(strict_types=1);

namespace Llfunnel\Tests\PHPStan\Rules\Symfony;

use Llfunnel\PHPStan\Rules\Symfony\ProviderNamingAndLocationRule;
use Llfunnel\PHPStan\Support\ProjectNamespace;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\CoversClass;

/**
 * @extends RuleTestCase<ProviderNamingAndLocationRule>
 */
#[CoversClass(ProviderNamingAndLocationRule::class)]
class ProviderNamingAndLocationRuleTest extends RuleTestCase
{
    private const string FIXTURE_DIRECTORY = __DIR__ . '/Fixture/ProviderNamingAndLocation';

    public function testRuleFlagsAClassInStateProviderWithoutTheSuffix(): void
    {
        $this->analyse([self::FIXTURE_DIRECTORY . '/CatalogAssembler.php'], [
            [
                'Acme\Catalog\Infrastructure\ApiPlatform\State\Provider\CatalogAssembler is in the'
                    . ' Infrastructure\ApiPlatform\State\Provider namespace but its name does not end in Provider:'
                    . ' rename it to CatalogAssemblerProvider.',
                7,
                sprintf(ProviderNamingAndLocationRule::MISSING_SUFFIX_TIP, 'Provider'),
            ],
        ]);
    }

    public function testRuleFlagsAProviderOutsideStateProvider(): void
    {
        $this->analyse([self::FIXTURE_DIRECTORY . '/SearchPayloadProvider.php'], [
            [
                'Acme\Catalog\Infrastructure\ApiPlatform\Serializer\SearchPayloadProvider is a provider under'
                    . ' Infrastructure\ApiPlatform outside Infrastructure\ApiPlatform\State\Provider: move it to'
                    . ' Acme\Catalog\Infrastructure\ApiPlatform\State\Provider\SearchPayloadProvider.',
                7,
                ProviderNamingAndLocationRule::MISPLACED_TIP,
            ],
        ]);
    }

    public function testRuleAcceptsProvidersNamedAndLocatedCorrectly(): void
    {
        $this->analyse([
            self::FIXTURE_DIRECTORY . '/MercureTokenProvider.php',
            self::FIXTURE_DIRECTORY . '/SchedulerScheduleProvider.php',
            self::FIXTURE_DIRECTORY . '/ScheduledJobDefinitionProvider.php',
            self::FIXTURE_DIRECTORY . '/TestNamespaceCatalogAssembler.php',
            self::FIXTURE_DIRECTORY . '/VendorCatalogAssembler.php',
        ], []);
    }

    protected function getRule(): Rule
    {
        return new ProviderNamingAndLocationRule(
            new ProjectNamespace('Acme', 'Acme\\Tests'),
            ['Provider'],
            ['Infrastructure\\ApiPlatform\\State\\Provider'],
            'Infrastructure\\ApiPlatform',
        );
    }
}
