<?php

declare(strict_types=1);

namespace Llfunnel\Tests\PHPStan\Rules\Core;

use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use Llfunnel\PHPStan\Rules\Core\MultiLineDeclarationDocblockRule;

/**
 * @extends RuleTestCase<MultiLineDeclarationDocblockRule>
 */
#[CoversClass(MultiLineDeclarationDocblockRule::class)]
class MultiLineDeclarationDocblockRuleTest extends RuleTestCase
{
    public function testRuleFlagsSingleLineDocblocksOnDeclarations(): void
    {
        $this->analyse([
            __DIR__ . '/Fixture/MultiLineDeclarationDocblock/SingleLineDocblockDeclarations.php.fixture',
        ], [
            [
                'Single-line docblock on class SingleLineClass is not allowed; use the multi-line /** ... */ form.',
                7,
                MultiLineDeclarationDocblockRule::TIP,
            ],
            [
                'Single-line docblock on method getItems() is not allowed; use the multi-line /** ... */ form.',
                13,
                MultiLineDeclarationDocblockRule::TIP,
            ],
            [
                'Single-line docblock on interface SingleLineInterface is not allowed; use the multi-line /** ... */ form.',
                20,
                MultiLineDeclarationDocblockRule::TIP,
            ],
            [
                'Single-line docblock on method listNames() is not allowed; use the multi-line /** ... */ form.',
                23,
                MultiLineDeclarationDocblockRule::TIP,
            ],
            [
                'Single-line docblock on trait SingleLineTrait is not allowed; use the multi-line /** ... */ form.',
                27,
                MultiLineDeclarationDocblockRule::TIP,
            ],
            [
                'Single-line docblock on enum SingleLineEnum is not allowed; use the multi-line /** ... */ form.',
                32,
                MultiLineDeclarationDocblockRule::TIP,
            ],
            [
                'Single-line docblock on function singleLineFunction() is not allowed; use the multi-line /** ... */ form.',
                38,
                MultiLineDeclarationDocblockRule::TIP,
            ],
            [
                'Single-line docblock on anonymous class is not allowed; use the multi-line /** ... */ form.',
                46,
                MultiLineDeclarationDocblockRule::TIP,
            ],
        ]);
    }

    public function testRuleAllowsMultiLineDeclarationsAndSingleLinePropertyDocblocks(): void
    {
        $this->analyse([
            __DIR__ . '/Fixture/MultiLineDeclarationDocblock/ConformingClass.php',
            __DIR__ . '/Fixture/MultiLineDeclarationDocblock/ConformingInterface.php',
            __DIR__ . '/Fixture/MultiLineDeclarationDocblock/ConformingTrait.php',
            __DIR__ . '/Fixture/MultiLineDeclarationDocblock/ConformingEnum.php',
            __DIR__ . '/Fixture/MultiLineDeclarationDocblock/ConformingFunctions.php',
        ], []);
    }

    protected function getRule(): Rule
    {
        return new MultiLineDeclarationDocblockRule();
    }

    protected function setUp(): void
    {
        parent::setUp();

        $files = glob(__DIR__ . '/Fixture/MultiLineDeclarationDocblock/*.{php,fixture}', GLOB_BRACE);
        if ($files === false) {
            return;
        }

        foreach ($files as $file) {
            require_once $file;
        }
    }
}
