<?php

declare(strict_types=1);

namespace Llfunnel\Tests\PHPStan\Rules\Core;

use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use Llfunnel\PHPStan\Rules\Core\ExplicitNegationRule;

/**
 * @extends RuleTestCase<ExplicitNegationRule>
 */
#[CoversClass(ExplicitNegationRule::class)]
class ExplicitNegationRuleTest extends RuleTestCase
{
    public function testRuleFlagsBooleanNotNegation(): void
    {
        $this->analyse([
            __DIR__ . '/Fixture/ExplicitNegation/InvalidNegation.php.fixture',
        ], [
            [
                ExplicitNegationRule::MESSAGE,
                16,
                ExplicitNegationRule::TIP,
            ],
            [
                ExplicitNegationRule::MESSAGE,
                20,
                ExplicitNegationRule::TIP,
            ],
            [
                ExplicitNegationRule::MESSAGE,
                24,
                ExplicitNegationRule::TIP,
            ],
            [
                ExplicitNegationRule::MESSAGE,
                28,
                ExplicitNegationRule::TIP,
            ],
            [
                ExplicitNegationRule::MESSAGE,
                32,
                ExplicitNegationRule::TIP,
            ],
        ]);
    }

    public function testRuleAllowsExplicitComparisons(): void
    {
        $this->analyse([
            __DIR__ . '/Fixture/ExplicitNegation/ValidExplicitComparisons.php',
        ], []);
    }

    protected function getRule(): Rule
    {
        return new ExplicitNegationRule();
    }
}
