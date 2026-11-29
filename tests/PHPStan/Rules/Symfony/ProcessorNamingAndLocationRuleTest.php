<?php

declare(strict_types=1);

namespace Llfunnel\Tests\PHPStan\Rules\Symfony;

use Llfunnel\PHPStan\Rules\Symfony\ProcessorNamingAndLocationRule;
use Llfunnel\PHPStan\Support\ProjectNamespace;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\CoversClass;

/**
 * @extends RuleTestCase<ProcessorNamingAndLocationRule>
 */
#[CoversClass(ProcessorNamingAndLocationRule::class)]
class ProcessorNamingAndLocationRuleTest extends RuleTestCase
{
    public function testRuleFlagsMisnamedAndMisplacedProcessors(): void
    {
        $this->analyse([
            __DIR__ . '/Fixture/ProcessorNamingAndLocation/Invoice/Infrastructure/ApiPlatform/State/Processor/InvoiceItemPayloadMapper.php',
            __DIR__ . '/Fixture/ProcessorNamingAndLocation/Invoice/Infrastructure/ApiPlatform/State/Processor/SettingInvoiceProcessor.php',
            __DIR__ . '/Fixture/ProcessorNamingAndLocation/Order/Infrastructure/ApiPlatform/Processor/DuplicateOrderProcessor.php',
            __DIR__ . '/Fixture/ProcessorNamingAndLocation/Order/Infrastructure/ApiPlatform/State/Processor/Grouped/GroupedOrderProcessor.php',
        ], [
            [
                'Class InvoiceItemPayloadMapper is in Infrastructure\ApiPlatform\State\Processor but does not end in Processor;'
                . ' rename it {Verb}{Thing}Processor or move it out of that folder.',
                7,
                sprintf(ProcessorNamingAndLocationRule::MISSING_SUFFIX_TIP, 'Processor'),
            ],
            [
                'Processor DuplicateOrderProcessor must live in Infrastructure\ApiPlatform\State\Processor;'
                . ' move it there and update its namespace.',
                7,
                ProcessorNamingAndLocationRule::MISPLACED_TIP,
            ],
            [
                'Processor GroupedOrderProcessor must live in Infrastructure\ApiPlatform\State\Processor;'
                . ' move it there and update its namespace.',
                7,
                ProcessorNamingAndLocationRule::MISPLACED_TIP,
            ],
            [
                'Processor SettingInvoiceProcessor must start with Create, Update, Delete, or an allowlisted verb;'
                . ' rename it {Verb}{Thing}Processor or add the verb to the configured allowlist deliberately.',
                7,
                sprintf(ProcessorNamingAndLocationRule::VERB_TIP, 'Processor'),
            ],
        ]);
    }

    public function testRuleAllowsValidNamesTestClassesAndOtherRoots(): void
    {
        $this->analyse([
            __DIR__ . '/Fixture/ProcessorNamingAndLocation/Invoice/Infrastructure/ApiPlatform/State/Processor/CreateInvoiceProcessor.php',
            __DIR__ . '/Fixture/ProcessorNamingAndLocation/Invoice/Infrastructure/ApiPlatform/State/Processor/RegisterInvoicePaymentProcessor.php',
            __DIR__ . '/Fixture/ProcessorNamingAndLocation/Invoice/Infrastructure/ApiPlatform/State/Normalizer/InvoiceItemPayloadNormalizer.php',
            __DIR__ . '/Fixture/ProcessorNamingAndLocation/Order/Domain/Service/OrderProcessor.php',
            __DIR__ . '/Fixture/ProcessorNamingAndLocation/Tests/Invoice/Infrastructure/ApiPlatform/State/Processor/SettingInvoiceProcessor.php',
            __DIR__ . '/Fixture/ProcessorNamingAndLocation/Vendor/Invoice/Infrastructure/ApiPlatform/State/Processor/SettingInvoiceProcessor.php',
        ], []);
    }

    protected function getRule(): Rule
    {
        return new ProcessorNamingAndLocationRule(
            new ProjectNamespace('Acme', 'Acme\\Tests'),
            ['Processor'],
            ['Infrastructure\\ApiPlatform\\State\\Processor'],
            ['Create', 'Update', 'Delete'],
            ['Register'],
            'Infrastructure\\ApiPlatform',
        );
    }
}
