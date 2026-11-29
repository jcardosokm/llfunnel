<?php

declare(strict_types=1);

namespace Llfunnel\Tests\PHPStan\Rules\Core;

use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use Llfunnel\PHPStan\Rules\Core\ForbiddenClassSuffixRule;
use Llfunnel\PHPStan\Support\ProjectNamespace;

/**
 * @extends RuleTestCase<ForbiddenClassSuffixRule>
 */
#[CoversClass(ForbiddenClassSuffixRule::class)]
class ForbiddenClassSuffixRuleTest extends RuleTestCase
{
    public function testRuleFlagsForbiddenClassSuffixes(): void
    {
        $this->analyse([
            __DIR__ . '/Fixture/ForbiddenClassSuffix/OrderManager.php',
            __DIR__ . '/Fixture/ForbiddenClassSuffix/StringHelper.php',
            __DIR__ . '/Fixture/ForbiddenClassSuffix/DateUtil.php',
            __DIR__ . '/Fixture/ForbiddenClassSuffix/ArrayUtils.php',
            __DIR__ . '/Fixture/ForbiddenClassSuffix/RootManager.php',
        ], [
            [
                'Class Acme\Order\Application\OrderManager ends with forbidden suffix Manager '
                . '(Manager, Helper, Util, Utils); rename it after its specific responsibility.',
                7,
                ForbiddenClassSuffixRule::TIP,
            ],
            [
                'Class Acme\Shared\Domain\StringHelper ends with forbidden suffix Helper '
                . '(Manager, Helper, Util, Utils); rename it after its specific responsibility.',
                7,
                ForbiddenClassSuffixRule::TIP,
            ],
            [
                'Class Acme\Shared\Infrastructure\DateUtil ends with forbidden suffix Util '
                . '(Manager, Helper, Util, Utils); rename it after its specific responsibility.',
                7,
                ForbiddenClassSuffixRule::TIP,
            ],
            [
                'Class Acme\Board\Application\ArrayUtils ends with forbidden suffix Utils '
                . '(Manager, Helper, Util, Utils); rename it after its specific responsibility.',
                7,
                ForbiddenClassSuffixRule::TIP,
            ],
            [
                'Class Acme\RootManager ends with forbidden suffix Manager '
                . '(Manager, Helper, Util, Utils); rename it after its specific responsibility.',
                7,
                ForbiddenClassSuffixRule::TIP,
            ],
        ]);
    }

    public function testRuleAllowsValidNamesTestClassesAndExternalNamespaces(): void
    {
        $this->analyse([
            __DIR__ . '/Fixture/ForbiddenClassSuffix/OrderService.php',
            __DIR__ . '/Fixture/ForbiddenClassSuffix/ManagerFactory.php',
            __DIR__ . '/Fixture/ForbiddenClassSuffix/TestsOrderManager.php',
            __DIR__ . '/Fixture/ForbiddenClassSuffix/ExternalVendorManager.php',
            __DIR__ . '/Fixture/ForbiddenClassSuffix/AnonymousClassHolder.php',
        ], []);
    }

    protected function getRule(): Rule
    {
        return new ForbiddenClassSuffixRule(
            new ProjectNamespace('Acme', 'Acme\\Tests'),
            ['Manager', 'Helper', 'Util', 'Utils'],
        );
    }

    protected function setUp(): void
    {
        parent::setUp();

        $files = glob(__DIR__ . '/Fixture/ForbiddenClassSuffix/*.php');
        if ($files === false) {
            return;
        }

        foreach ($files as $file) {
            require_once $file;
        }
    }
}
