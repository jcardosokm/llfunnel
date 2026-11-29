<?php

declare(strict_types=1);

namespace Llfunnel\Tests\PHPStan\Rules\Symfony;

use Llfunnel\PHPStan\Rules\Symfony\StateMethodInheritDocRule;
use Llfunnel\PHPStan\Support\ProjectNamespace;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\CoversClass;

/**
 * @extends RuleTestCase<StateMethodInheritDocRule>
 */
#[CoversClass(StateMethodInheritDocRule::class)]
class StateMethodInheritDocRuleTest extends RuleTestCase
{
    public function testRuleFlagsProvideAndProcessWithoutInheritDoc(): void
    {
        $this->analyse([
            __DIR__ . '/Fixture/StateMethodInheritDoc/ProviderWithoutDocblock.php.fixture',
            __DIR__ . '/Fixture/StateMethodInheritDoc/ProviderWithDocblockWithoutInheritDoc.php.fixture',
            __DIR__ . '/Fixture/StateMethodInheritDoc/ProcessorWithoutDocblock.php.fixture',
            __DIR__ . '/Fixture/StateMethodInheritDoc/IndirectProviderWithoutDocblock.php.fixture',
        ], [
            [
                'Method Acme\Catalog\Infrastructure\ApiPlatform\State\Provider\ProviderWithoutDocblock::provide() '
                . 'implements ApiPlatform\State\ProviderInterface without @inheritDoc; add @inheritDoc to its docblock.',
                15,
                StateMethodInheritDocRule::TIP,
            ],
            [
                'Method Acme\Catalog\Infrastructure\ApiPlatform\State\Provider\ProviderWithDocblockWithoutInheritDoc::provide() '
                . 'implements ApiPlatform\State\ProviderInterface without @inheritDoc; add @inheritDoc to its docblock.',
                19,
                StateMethodInheritDocRule::TIP,
            ],
            [
                'Method Acme\Order\Infrastructure\ApiPlatform\State\Processor\ProcessorWithoutDocblock::process() '
                . 'implements ApiPlatform\State\ProcessorInterface without @inheritDoc; add @inheritDoc to its docblock.',
                15,
                StateMethodInheritDocRule::TIP,
            ],
            [
                'Method Acme\Catalog\Infrastructure\ApiPlatform\State\Provider\IndirectProviderWithoutDocblock::provide() '
                . 'implements ApiPlatform\State\ProviderInterface without @inheritDoc; add @inheritDoc to its docblock.',
                11,
                StateMethodInheritDocRule::TIP,
            ],
        ]);
    }

    public function testRuleAllowsConformingAndUnrelatedClasses(): void
    {
        $this->analyse([
            __DIR__ . '/Fixture/StateMethodInheritDoc/ConformingProvider.php',
            __DIR__ . '/Fixture/StateMethodInheritDoc/ConformingProviderWithBraces.php',
            __DIR__ . '/Fixture/StateMethodInheritDoc/ConformingProcessor.php',
            __DIR__ . '/Fixture/StateMethodInheritDoc/NonStateClass.php',
            __DIR__ . '/Fixture/StateMethodInheritDoc/AbstractBaseProvider.php',
            __DIR__ . '/Fixture/StateMethodInheritDoc/ProviderSubInterface.php',
            __DIR__ . '/Fixture/StateMethodInheritDoc/TestNamespaceProviderWithoutDocblock.php.fixture',
            __DIR__ . '/Fixture/StateMethodInheritDoc/VendorProviderWithoutDocblock.php.fixture',
        ], []);
    }

    protected function getRule(): Rule
    {
        return new StateMethodInheritDocRule(new ProjectNamespace('Acme', 'Acme\\Tests'));
    }

    protected function setUp(): void
    {
        parent::setUp();

        $files = array_merge(
            $this->files(__DIR__ . '/Fixture/Stubs/ApiPlatform/State/*.php'),
            $this->files(__DIR__ . '/Fixture/Stubs/ApiPlatform/Metadata/*.php'),
            $this->files(__DIR__ . '/Fixture/StateMethodInheritDoc/*.{php,fixture}', GLOB_BRACE),
        );

        foreach ($files as $file) {
            require_once $file;
        }
    }

    /**
     * @return list<string>
     */
    private function files(string $pattern, int $flags = 0): array
    {
        $files = glob($pattern, $flags);

        return $files === false ? [] : $files;
    }
}
