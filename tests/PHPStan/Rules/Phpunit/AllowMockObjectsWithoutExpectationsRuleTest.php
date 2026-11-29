<?php

declare(strict_types=1);

namespace Llfunnel\Tests\PHPStan\Rules\Phpunit;

use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use Llfunnel\PHPStan\Rules\Phpunit\AllowMockObjectsWithoutExpectationsRule;

/**
 * @extends RuleTestCase<AllowMockObjectsWithoutExpectationsRule>
 */
#[CoversClass(AllowMockObjectsWithoutExpectationsRule::class)]
class AllowMockObjectsWithoutExpectationsRuleTest extends RuleTestCase
{
    private const string MESSAGE = '#[AllowMockObjectsWithoutExpectations] is not allowed; give the mock an '
        . 'expectation or drop the attribute and mock only what the test asserts on.';

    public function testRuleFlagsTheAttributeAtClassMethodAndFullyQualifiedLevels(): void
    {
        $this->analyse([
            __DIR__ . '/Fixture/AllowMockObjectsWithoutExpectations/ClassLevelAttribute.php.fixture',
            __DIR__ . '/Fixture/AllowMockObjectsWithoutExpectations/AliasedAttribute.php.fixture',
            __DIR__ . '/Fixture/AllowMockObjectsWithoutExpectations/FullyQualifiedAttribute.php.fixture',
            __DIR__ . '/Fixture/AllowMockObjectsWithoutExpectations/MethodLevelAttribute.php.fixture',
        ], [
            [self::MESSAGE, 9, AllowMockObjectsWithoutExpectationsRule::TIP],
            [self::MESSAGE, 10, AllowMockObjectsWithoutExpectationsRule::TIP],
            [self::MESSAGE, 10, AllowMockObjectsWithoutExpectationsRule::TIP],
            [self::MESSAGE, 12, AllowMockObjectsWithoutExpectationsRule::TIP],
        ]);
    }

    public function testRuleAllowsTestsWithoutTheAttribute(): void
    {
        $this->analyse([
            __DIR__ . '/Fixture/AllowMockObjectsWithoutExpectations/ExpectingMocks.php.fixture',
        ], []);
    }

    protected function getRule(): Rule
    {
        return new AllowMockObjectsWithoutExpectationsRule([
            'PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations',
        ]);
    }

    protected function setUp(): void
    {
        parent::setUp();

        $files = glob(__DIR__ . '/Fixture/AllowMockObjectsWithoutExpectations/*.fixture');
        if ($files === false) {
            return;
        }

        foreach ($files as $file) {
            require_once $file;
        }
    }
}
