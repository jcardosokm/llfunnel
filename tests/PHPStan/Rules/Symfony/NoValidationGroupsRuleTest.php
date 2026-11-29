<?php

declare(strict_types=1);

namespace Llfunnel\Tests\PHPStan\Rules\Symfony;

use Llfunnel\PHPStan\Rules\Symfony\NoValidationGroupsRule;
use Llfunnel\PHPStan\Support\ProjectNamespace;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\CoversClass;

/**
 * @extends RuleTestCase<NoValidationGroupsRule>
 */
#[CoversClass(NoValidationGroupsRule::class)]
class NoValidationGroupsRuleTest extends RuleTestCase
{
    public function testRuleFlagsAssertAttributesWithGroupsArgument(): void
    {
        $this->analyse([
            __DIR__ . '/Fixture/NoValidationGroups/InvalidValidationGroups.php',
            __DIR__ . '/Fixture/NoValidationGroups/FullyQualifiedValidationGroups.php.fixture',
        ], [
            [
                'Validation attribute Symfony\Component\Validator\Constraints\Callback must not use the groups: argument; '
                . 'express Create/Update differences as separate commands.',
                10,
                NoValidationGroupsRule::TIP,
            ],
            [
                'Validation attribute Symfony\Component\Validator\Constraints\NotBlank must not use the groups: argument; '
                . 'express Create/Update differences as separate commands.',
                13,
                NoValidationGroupsRule::TIP,
            ],
            [
                'Validation attribute Symfony\Component\Validator\Constraints\NotBlank must not use the groups: argument; '
                . 'express Create/Update differences as separate commands.',
                16,
                NoValidationGroupsRule::TIP,
            ],
            [
                'Validation attribute Symfony\Component\Validator\Constraints\NotBlank must not use the groups: argument; '
                . 'express Create/Update differences as separate commands.',
                19,
                NoValidationGroupsRule::TIP,
            ],
            [
                'Validation attribute Symfony\Component\Validator\Constraints\Length must not use the groups: argument; '
                . 'express Create/Update differences as separate commands.',
                25,
                NoValidationGroupsRule::TIP,
            ],
            [
                'Validation attribute Symfony\Component\Validator\Constraints\NotBlank must not use the groups: argument; '
                . 'express Create/Update differences as separate commands.',
                28,
                NoValidationGroupsRule::TIP,
            ],
            [
                'Validation attribute Symfony\Component\Validator\Constraints\Length must not use the groups: argument; '
                . 'express Create/Update differences as separate commands.',
                9,
                NoValidationGroupsRule::TIP,
            ],
        ]);
    }

    public function testRuleAllowsAssertAttributesWithoutGroupsAndNonConstraintAttributes(): void
    {
        $this->analyse([
            __DIR__ . '/Fixture/NoValidationGroups/ValidValidationAttributes.php',
            __DIR__ . '/Fixture/NoValidationGroups/TestNamespaceValidationGroups.php',
            __DIR__ . '/Fixture/NoValidationGroups/VendorValidationGroups.php',
            __DIR__ . '/Fixture/NoValidationGroups/CustomAttributeWithGroups.php',
            __DIR__ . '/Fixture/NoValidationGroups/CustomGroupsAttribute.php',
        ], []);
    }

    protected function getRule(): Rule
    {
        return new NoValidationGroupsRule(new ProjectNamespace('Acme', 'Acme\\Tests'));
    }

    protected function setUp(): void
    {
        parent::setUp();

        $files = glob(__DIR__ . '/Fixture/NoValidationGroups/*.{php,fixture}', GLOB_BRACE);
        if ($files === false) {
            return;
        }

        foreach ($files as $file) {
            require_once $file;
        }
    }
}
