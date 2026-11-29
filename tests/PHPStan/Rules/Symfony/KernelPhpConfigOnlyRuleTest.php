<?php

declare(strict_types=1);

namespace Llfunnel\Tests\PHPStan\Rules\Symfony;

use Llfunnel\PHPStan\Rules\Symfony\KernelPhpConfigOnlyRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\CoversClass;

/**
 * @extends RuleTestCase<KernelPhpConfigOnlyRule>
 */
#[CoversClass(KernelPhpConfigOnlyRule::class)]
class KernelPhpConfigOnlyRuleTest extends RuleTestCase
{
    private const string KERNEL_CLASS = 'Acme\\Kernel';

    public function testRuleFlagsNonPhpConfigImportsInKernel(): void
    {
        $this->analyse([__DIR__ . '/Fixture/KernelPhpConfigOnly/KernelInvalidImportsFixture.php'], [
            [sprintf(KernelPhpConfigOnlyRule::MESSAGE, self::KERNEL_CLASS), 17, $this->tip()],
            [sprintf(KernelPhpConfigOnlyRule::MESSAGE, self::KERNEL_CLASS), 18, $this->tip()],
            [sprintf(KernelPhpConfigOnlyRule::MESSAGE, self::KERNEL_CLASS), 19, $this->tip()],
            [sprintf(KernelPhpConfigOnlyRule::MESSAGE, self::KERNEL_CLASS), 20, $this->tip()],
            [sprintf(KernelPhpConfigOnlyRule::MESSAGE, self::KERNEL_CLASS), 22, $this->tip()],
            [sprintf(KernelPhpConfigOnlyRule::MESSAGE, self::KERNEL_CLASS), 23, $this->tip()],
            [sprintf(KernelPhpConfigOnlyRule::MESSAGE, self::KERNEL_CLASS), 32, $this->tip()],
            [sprintf(KernelPhpConfigOnlyRule::MESSAGE, self::KERNEL_CLASS), 33, $this->tip()],
        ]);
    }

    public function testRuleAllowsImportsOutsideKernel(): void
    {
        $this->analyse([__DIR__ . '/Fixture/KernelPhpConfigOnly/NonKernelImportFixture.php'], []);
    }

    protected function getRule(): Rule
    {
        return new KernelPhpConfigOnlyRule(self::KERNEL_CLASS);
    }

    protected function setUp(): void
    {
        parent::setUp();

        $files = glob(__DIR__ . '/Fixture/KernelPhpConfigOnly/*.php');
        if ($files === false) {
            return;
        }

        foreach ($files as $file) {
            require_once $file;
        }
    }

    private function tip(): string
    {
        return sprintf(KernelPhpConfigOnlyRule::TIP, self::KERNEL_CLASS);
    }
}
