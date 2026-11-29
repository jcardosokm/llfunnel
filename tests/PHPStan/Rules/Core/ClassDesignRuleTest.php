<?php

declare(strict_types=1);

namespace Llfunnel\Tests\PHPStan\Rules\Core;

use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use Llfunnel\PHPStan\Rules\Core\ClassDesignRule;
use Llfunnel\PHPStan\Support\ProjectNamespace;

/**
 * @extends RuleTestCase<ClassDesignRule>
 */
#[CoversClass(ClassDesignRule::class)]
class ClassDesignRuleTest extends RuleTestCase
{
    public function testRuleFlagsFinalClassesInSrc(): void
    {
        $this->analyse([
            __DIR__ . '/Fixture/ClassDesign/FinalClass.php',
            __DIR__ . '/Fixture/ClassDesign/FinalReadonlyCommand.php',
        ], [
            [
                'Class Acme\Order\Application\Service\FinalClass must not be declared final; remove the final keyword.',
                7,
                ClassDesignRule::FINAL_TIP,
            ],
            [
                'Class Acme\Order\Application\Command\CreateOrder\FinalReadonlyCommand must not be declared final; remove the final keyword.',
                7,
                ClassDesignRule::FINAL_TIP,
            ],
        ]);
    }

    public function testRuleRequiresReadonlyForRoleNamespaces(): void
    {
        $this->analyse([
            __DIR__ . '/Fixture/ClassDesign/FinalNonReadonlyCommand.php',
            __DIR__ . '/Fixture/ClassDesign/NonReadonlyCommand.php',
            __DIR__ . '/Fixture/ClassDesign/NonReadonlyCommandRoot.php',
            __DIR__ . '/Fixture/ClassDesign/NonReadonlyProcessor.php',
            __DIR__ . '/Fixture/ClassDesign/NonReadonlyProvider.php',
            __DIR__ . '/Fixture/ClassDesign/NonReadonlyValueObject.php',
        ], [
            [
                'Class Acme\Order\Application\Command\CreateOrder\FinalNonReadonlyCommand must not be declared final; '
                . 'remove the final keyword.',
                7,
                ClassDesignRule::FINAL_TIP,
            ],
            [
                'Class Acme\Order\Application\Command\CreateOrder\FinalNonReadonlyCommand in '
                . 'Acme\Order\Application\Command\CreateOrder must be declared readonly; add the readonly keyword.',
                7,
                ClassDesignRule::READONLY_TIP,
            ],
            [
                'Class Acme\Order\Application\Command\CreateOrder\NonReadonlyCommand in '
                . 'Acme\Order\Application\Command\CreateOrder must be declared readonly; add the readonly keyword.',
                7,
                ClassDesignRule::READONLY_TIP,
            ],
            [
                'Class Acme\Order\Application\Command\NonReadonlyCommandRoot in '
                . 'Acme\Order\Application\Command must be declared readonly; add the readonly keyword.',
                7,
                ClassDesignRule::READONLY_TIP,
            ],
            [
                'Class Acme\Order\Infrastructure\ApiPlatform\State\Processor\NonReadonlyProcessor in '
                . 'Acme\Order\Infrastructure\ApiPlatform\State\Processor must be declared readonly; add the readonly keyword.',
                7,
                ClassDesignRule::READONLY_TIP,
            ],
            [
                'Class Acme\Order\Infrastructure\ApiPlatform\State\Provider\NonReadonlyProvider in '
                . 'Acme\Order\Infrastructure\ApiPlatform\State\Provider must be declared readonly; add the readonly keyword.',
                7,
                ClassDesignRule::READONLY_TIP,
            ],
            [
                'Class Acme\Order\Domain\ValueObject\NonReadonlyValueObject in '
                . 'Acme\Order\Domain\ValueObject must be declared readonly; add the readonly keyword.',
                7,
                ClassDesignRule::READONLY_TIP,
            ],
        ]);
    }

    public function testRuleForbidsReadonlyOnDoctrineEntities(): void
    {
        $this->analyse([
            __DIR__ . '/Fixture/ClassDesign/ReadonlyEntity.php',
        ], [
            [
                'Class Acme\Order\Domain\Entity\ReadonlyEntity has #[Doctrine\ORM\Mapping\Entity] and must not be declared readonly; '
                . 'remove the readonly keyword.',
                9,
                ClassDesignRule::MUTABLE_TIP,
            ],
        ]);
    }

    public function testRuleAllowsConformingClassesInterfacesAnonymousAndTests(): void
    {
        $this->analyse([
            __DIR__ . '/Fixture/ClassDesign/ValidReadonlyCommand.php',
            __DIR__ . '/Fixture/ClassDesign/ValidReadonlyProcessor.php',
            __DIR__ . '/Fixture/ClassDesign/ValidReadonlyProvider.php',
            __DIR__ . '/Fixture/ClassDesign/ValidReadonlyValueObject.php',
            __DIR__ . '/Fixture/ClassDesign/ValidEntity.php',
            __DIR__ . '/Fixture/ClassDesign/ValidCommandInterface.php',
            __DIR__ . '/Fixture/ClassDesign/ValidServiceWithAnonymousClass.php',
            __DIR__ . '/Fixture/ClassDesign/TestsFinalClass.php',
        ], []);
    }

    protected function getRule(): Rule
    {
        return new ClassDesignRule(
            new ProjectNamespace('Acme', 'Acme\\Tests'),
            true,
            ['Application\\Command', 'State\\Processor', 'State\\Provider', 'Domain\\ValueObject'],
            ['Doctrine\\ORM\\Mapping\\Entity'],
        );
    }

    protected function setUp(): void
    {
        parent::setUp();

        $files = glob(__DIR__ . '/Fixture/ClassDesign/*.php');
        if ($files === false) {
            return;
        }

        foreach ($files as $file) {
            require_once $file;
        }
    }
}
