<?php

declare(strict_types=1);

namespace Llfunnel\Tests\PHPStan\Rules\Symfony;

use Llfunnel\PHPStan\Rules\Symfony\NoAssertValidOnEntityCommandPropertyRule;
use Llfunnel\PHPStan\Support\ProjectNamespace;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\CoversClass;

/**
 * @extends RuleTestCase<NoAssertValidOnEntityCommandPropertyRule>
 */
#[CoversClass(NoAssertValidOnEntityCommandPropertyRule::class)]
class NoAssertValidOnEntityCommandPropertyRuleTest extends RuleTestCase
{
    private const string FIXTURE_DIRECTORY = __DIR__ . '/Fixture/NoAssertValidOnEntityCommandProperty';

    public function testRuleFlagsEntityTypedPropertiesWithAssertValidInCommands(): void
    {
        $this->analyse([self::FIXTURE_DIRECTORY . '/InvalidCommandWithEntityProperties.php'], [
            [
                $this->expectedMessage('directEntity', 'FixtureEntity'),
                15,
                NoAssertValidOnEntityCommandPropertyRule::TIP,
            ],
            [
                $this->expectedMessage('entityList', 'FixtureEntity'),
                19,
                NoAssertValidOnEntityCommandPropertyRule::TIP,
            ],
            [
                $this->expectedMessage('entityCollection', 'FixtureEntity'),
                23,
                NoAssertValidOnEntityCommandPropertyRule::TIP,
            ],
            [
                $this->expectedMessage('phpDocOnlyEntity', 'FixtureEntity'),
                26,
                NoAssertValidOnEntityCommandPropertyRule::TIP,
            ],
            [
                $this->expectedMessage('unmappedEntity', 'UnmappedEntity'),
                29,
                NoAssertValidOnEntityCommandPropertyRule::TIP,
            ],
            [
                $this->expectedMessage('nullableEntity', 'FixtureEntity'),
                36,
                NoAssertValidOnEntityCommandPropertyRule::TIP,
            ],
            [
                $this->expectedMessage('promotedEntities', 'FixtureEntity'),
                38,
                NoAssertValidOnEntityCommandPropertyRule::TIP,
            ],
            [
                $this->expectedMessage('unionWithEntity', 'FixtureEntity'),
                40,
                NoAssertValidOnEntityCommandPropertyRule::TIP,
            ],
        ]);
    }

    public function testRuleAllowsDtoPropertiesNonValidEntityPropertiesAndOtherNamespaces(): void
    {
        $this->analyse([
            self::FIXTURE_DIRECTORY . '/ValidCommandWithDtoAndNonValidEntity.php',
            self::FIXTURE_DIRECTORY . '/DtoOutsideCommandNamespace.php',
            self::FIXTURE_DIRECTORY . '/TestNamespaceCommand.php',
            self::FIXTURE_DIRECTORY . '/FixtureDto.php',
            self::FIXTURE_DIRECTORY . '/FixtureEntity.php',
            self::FIXTURE_DIRECTORY . '/UnmappedEntity.php',
        ], []);
    }

    protected function getRule(): Rule
    {
        return new NoAssertValidOnEntityCommandPropertyRule(
            new ProjectNamespace('Acme', 'Acme\\Tests'),
            'Application\\Command',
            'Domain\\Entity',
        );
    }

    protected function setUp(): void
    {
        parent::setUp();

        $files = glob(self::FIXTURE_DIRECTORY . '/*.php');
        if ($files === false) {
            return;
        }

        foreach ($files as $file) {
            require_once $file;
        }
    }

    private function expectedMessage(string $propertyName, string $entityShortName): string
    {
        return sprintf(
            'Command property Acme\Fixture\Application\Command\CreateOrder\InvalidCommandWithEntityProperties::$%s '
            . 'holds entity Acme\Fixture\Domain\Entity\%s and must not use #[Assert\Valid]; '
            . 'remove #[Assert\Valid] and validate invariants with command constraints.',
            $propertyName,
            $entityShortName,
        );
    }
}
