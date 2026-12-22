<?php

declare(strict_types=1);

namespace Llfunnel\Tests\PHPStan\Rules\Core;

use Llfunnel\PHPStan\Rules\Core\NoEmptyArrayComparisonRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\CoversClass;

/**
 * @extends RuleTestCase<NoEmptyArrayComparisonRule>
 */
#[CoversClass(NoEmptyArrayComparisonRule::class)]
class NoEmptyArrayComparisonRuleTest extends RuleTestCase
{
    public function testFlagsStrictComparisonsWithEmptyArray(): void
    {
        $this->analyse([
            __DIR__ . '/Fixture/NoEmptyArrayComparison/InvalidStrictComparison.php.fixture',
        ], [
            [
                NoEmptyArrayComparisonRule::EMPTY_MESSAGE,
                11,
                NoEmptyArrayComparisonRule::TIP,
            ],
            [
                NoEmptyArrayComparisonRule::EMPTY_MESSAGE,
                15,
                NoEmptyArrayComparisonRule::TIP,
            ],
            [
                NoEmptyArrayComparisonRule::NON_EMPTY_MESSAGE,
                19,
                NoEmptyArrayComparisonRule::TIP,
            ],
            [
                NoEmptyArrayComparisonRule::NON_EMPTY_MESSAGE,
                23,
                NoEmptyArrayComparisonRule::TIP,
            ],
        ]);
    }

    public function testFlagsLooseAndLongComparisonsWithEmptyArray(): void
    {
        $this->analyse([
            __DIR__ . '/Fixture/NoEmptyArrayComparison/InvalidLooseAndLongComparison.php.fixture',
        ], [
            [
                NoEmptyArrayComparisonRule::EMPTY_MESSAGE,
                11,
                NoEmptyArrayComparisonRule::TIP,
            ],
            [
                NoEmptyArrayComparisonRule::NON_EMPTY_MESSAGE,
                12,
                NoEmptyArrayComparisonRule::TIP,
            ],
            [
                NoEmptyArrayComparisonRule::EMPTY_MESSAGE,
                13,
                NoEmptyArrayComparisonRule::TIP,
            ],
            [
                NoEmptyArrayComparisonRule::NON_EMPTY_MESSAGE,
                14,
                NoEmptyArrayComparisonRule::TIP,
            ],
            [
                NoEmptyArrayComparisonRule::EMPTY_MESSAGE,
                15,
                NoEmptyArrayComparisonRule::TIP,
            ],
        ]);
    }

    public function testAllowsComparisonsWithoutEmptyArrayLiteral(): void
    {
        $this->analyse([
            __DIR__ . '/Fixture/NoEmptyArrayComparison/ValidComparison.php',
        ], []);
    }

    protected function getRule(): Rule
    {
        return new NoEmptyArrayComparisonRule();
    }
}
