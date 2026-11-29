<?php

declare(strict_types=1);

namespace Llfunnel\Tests\PHPStan\Rules\Core;

use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use Llfunnel\PHPStan\Rules\Core\NoPhpmdSuppressionRule;

/**
 * @extends RuleTestCase<NoPhpmdSuppressionRule>
 */
#[CoversClass(NoPhpmdSuppressionRule::class)]
class NoPhpmdSuppressionRuleTest extends RuleTestCase
{
    public function testRuleFlagsPhpmdSuppressionsOnSupportedDeclarations(): void
    {
        $this->analyse([
            __DIR__ . '/Fixture/NoPhpmdSuppression/ViolatingDeclarations.php.fixture',
        ], [
            [NoPhpmdSuppressionRule::MESSAGE, 10, NoPhpmdSuppressionRule::TIP],
            [NoPhpmdSuppressionRule::MESSAGE, 15, NoPhpmdSuppressionRule::TIP],
            [NoPhpmdSuppressionRule::MESSAGE, 20, NoPhpmdSuppressionRule::TIP],
            [NoPhpmdSuppressionRule::MESSAGE, 29, NoPhpmdSuppressionRule::TIP],
            [NoPhpmdSuppressionRule::MESSAGE, 36, NoPhpmdSuppressionRule::TIP],
            [NoPhpmdSuppressionRule::MESSAGE, 43, NoPhpmdSuppressionRule::TIP],
            [NoPhpmdSuppressionRule::MESSAGE, 51, NoPhpmdSuppressionRule::TIP],
        ]);
    }

    public function testRuleAllowsConformingDeclarationsAndNonPhpmdSuppressions(): void
    {
        $this->analyse([
            __DIR__ . '/Fixture/NoPhpmdSuppression/ConformingDeclarations.php',
        ], []);
    }

    protected function getRule(): Rule
    {
        return new NoPhpmdSuppressionRule();
    }

    protected function setUp(): void
    {
        parent::setUp();

        $files = glob(__DIR__ . '/Fixture/NoPhpmdSuppression/*.{php,fixture}', GLOB_BRACE);
        if ($files === false) {
            return;
        }

        foreach ($files as $file) {
            require_once $file;
        }
    }
}
