<?php

declare(strict_types=1);

namespace Llfunnel\Tests\PHPStan\Rules\Phpunit;

use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use Llfunnel\PHPStan\Rules\Phpunit\TestClassCoversOneClassRule;
use Llfunnel\PHPStan\Support\ProjectNamespace;

/**
 * @extends RuleTestCase<TestClassCoversOneClassRule>
 */
#[CoversClass(TestClassCoversOneClassRule::class)]
class TestClassCoversOneClassRuleTest extends RuleTestCase
{
    public function testRuleFlagsInvalidCoverageAndMismatchedTests(): void
    {
        $this->analyse([
            __DIR__ . '/Fixture/TestClassCoversOneClass/MissingCoversAttribute.php.fixture',
            __DIR__ . '/Fixture/TestClassCoversOneClass/WrongNamespaceFoo.php.fixture',
            __DIR__ . '/Fixture/TestClassCoversOneClass/VendorTarget.php.fixture',
            __DIR__ . '/Fixture/TestClassCoversOneClass/WrongName.php.fixture',
            __DIR__ . '/Fixture/TestClassCoversOneClass/CombinedCoversAttributes.php.fixture',
            __DIR__ . '/Fixture/TestClassCoversOneClass/MultipleCoversClass.php.fixture',
            __DIR__ . '/Fixture/TestClassCoversOneClass/WrongPairCommandHandler.php.fixture',
            __DIR__ . '/Fixture/TestClassCoversOneClass/ExtraCommandHandler.php.fixture',
        ], [
            [
                'Test class Llfunnel\Tests\Unit\Fixture\TestClassCoversOneClass\MissingCoversAttributeTest must declare '
                . 'exactly one #[CoversClass] attribute (or #[CoversNothing] if it covers no class).',
                9,
                TestClassCoversOneClassRule::TIP,
            ],
            [
                'Test class Llfunnel\Tests\Unit\Fixture\TestClassCoversOneClass\Nested\WrongNamespaceFooTest covers '
                . 'Acme\Fixture\TestClassCoversOneClass\Foo, so it must be named and located at '
                . 'Llfunnel\Tests\Unit\Fixture\TestClassCoversOneClass\FooTest.',
                11,
                TestClassCoversOneClassRule::TIP,
            ],
            [
                'Test class Llfunnel\Tests\Unit\Fixture\TestClassCoversOneClass\VendorTargetTest covers stdClass '
                . 'outside the Acme namespace; use #[CoversNothing] for targets outside it.',
                11,
                TestClassCoversOneClassRule::TIP,
            ],
            [
                'Test class Llfunnel\Tests\Unit\Fixture\TestClassCoversOneClass\WrongNameTest covers '
                . 'Acme\Fixture\TestClassCoversOneClass\Foo, so it must be named and located at '
                . 'Llfunnel\Tests\Unit\Fixture\TestClassCoversOneClass\FooTest.',
                11,
                TestClassCoversOneClassRule::TIP,
            ],
            [
                'Test class Llfunnel\Tests\Unit\Fixture\TestClassCoversOneClass\CombinedCoversAttributesTest cannot '
                . 'combine #[CoversNothing] with #[CoversClass]; remove #[CoversNothing] or all #[CoversClass] attributes.',
                12,
                TestClassCoversOneClassRule::TIP,
            ],
            [
                'Test class Llfunnel\Tests\Unit\Fixture\TestClassCoversOneClass\MultipleCoversClassTest declares '
                . '2 #[CoversClass] attributes, but only 1 is allowed; split extra targets into their own '
                . '{Covered}Test classes.',
                12,
                TestClassCoversOneClassRule::TIP,
            ],
            [
                'Test class Llfunnel\Tests\Unit\Fixture\TestClassCoversOneClass\WrongPairCommandHandlerTest may only '
                . 'pair its *CommandHandler with its matching *Command; move the extra target into its own '
                . '{Covered}Test class.',
                12,
                TestClassCoversOneClassRule::TIP,
            ],
            [
                'Test class Llfunnel\Tests\Unit\Fixture\TestClassCoversOneClass\ExtraCommandHandlerTest declares '
                . '3 #[CoversClass] attributes, but a *CommandHandlerTest may cover at most its handler and matching '
                . '*Command; split extra targets into their own {Covered}Test classes.',
                13,
                TestClassCoversOneClassRule::TIP,
            ],
        ]);
    }

    public function testRuleAllowsConformingTestsAndNonUnitTests(): void
    {
        $this->analyse([
            __DIR__ . '/Fixture/TestClassCoversOneClass/Foo.php.fixture',
            __DIR__ . '/Fixture/TestClassCoversOneClass/CreateOrderCommandHandler.php.fixture',
            __DIR__ . '/Fixture/TestClassCoversOneClass/SingleCommandHandler.php.fixture',
            __DIR__ . '/Fixture/TestClassCoversOneClass/CoversNothing.php.fixture',
            __DIR__ . '/Fixture/TestClassCoversOneClass/AbstractFooTestCase.php.fixture',
            __DIR__ . '/Fixture/TestClassCoversOneClass/NonTestHelper.php.fixture',
            __DIR__ . '/Fixture/TestClassCoversOneClass/NonUnitNamespace.php.fixture',
        ], []);
    }

    protected function getRule(): Rule
    {
        return new TestClassCoversOneClassRule(
            new ProjectNamespace('Acme', 'Llfunnel\Tests'),
            'Unit',
            'Test',
        );
    }

    protected function setUp(): void
    {
        parent::setUp();

        $files = glob(__DIR__ . '/Fixture/TestClassCoversOneClass/*.{php,fixture}', GLOB_BRACE);
        if ($files === false) {
            return;
        }

        foreach ($files as $file) {
            require_once $file;
        }

        $sourceFiles = glob(__DIR__ . '/Fixture/TestClassCoversOneClass/Source/*.php');
        if ($sourceFiles === false) {
            return;
        }

        foreach ($sourceFiles as $sourceFile) {
            require_once $sourceFile;
        }
    }
}
