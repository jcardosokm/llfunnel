<?php

declare(strict_types=1);

namespace Llfunnel\Tests\PHPStan\Rules\Symfony;

use Llfunnel\PHPStan\Rules\Symfony\NoThinFindWrapperRule;
use Llfunnel\PHPStan\Support\ProjectNamespace;
use Llfunnel\Tests\PHPStan\Rules\Symfony\Fixture\NoThinFindWrapper\ServiceEntityRepository;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\CoversClass;

/**
 * @extends RuleTestCase<NoThinFindWrapperRule>
 */
#[CoversClass(NoThinFindWrapperRule::class)]
class NoThinFindWrapperRuleTest extends RuleTestCase
{
    private const string FIXTURE_DIRECTORY = __DIR__ . '/Fixture/NoThinFindWrapper';

    private const string REPOSITORY_CLASS = 'Acme\\User\\Infrastructure\\Persistence\\Doctrine\\Repository\\ThinFindWrapperRepository';

    public function testRuleFlagsThinFindWrappersInRepositories(): void
    {
        $this->analyse([self::FIXTURE_DIRECTORY . '/ThinFindWrapperRepository.php'], [
            [
                sprintf(
                    'Repository method %s::findByIdWrapper() is a thin wrapper around $this->find();'
                    . ' call find() directly at the call site instead.',
                    self::REPOSITORY_CLASS,
                ),
                21,
                sprintf(
                    'Replace calls to findByIdWrapper() with direct ->find(...) calls on the repository '
                    . 'at each call site and delete findByIdWrapper() from %s.',
                    self::REPOSITORY_CLASS,
                ),
            ],
            [
                sprintf(
                    'Repository method %s::findByEmailWrapper() is a thin wrapper around $this->findOneBy(); '
                    . 'call findOneBy() directly at the call site instead.',
                    self::REPOSITORY_CLASS,
                ),
                26,
                sprintf(
                    'Replace calls to findByEmailWrapper() with direct ->findOneBy(...) calls on the repository '
                    . 'at each call site and delete findByEmailWrapper() from %s.',
                    self::REPOSITORY_CLASS,
                ),
            ],
            [
                sprintf(
                    'Repository method %s::findAllActiveWrapper() is a thin wrapper around $this->findBy(); '
                    . 'call findBy() directly at the call site instead.',
                    self::REPOSITORY_CLASS,
                ),
                34,
                sprintf(
                    'Replace calls to findAllActiveWrapper() with direct ->findBy(...) calls on the repository '
                    . 'at each call site and delete findAllActiveWrapper() from %s.',
                    self::REPOSITORY_CLASS,
                ),
            ],
        ]);
    }

    public function testRuleAllowsInterfaceImplementationsNonRepositoriesAndOtherNamespaces(): void
    {
        $this->analyse([
            self::FIXTURE_DIRECTORY . '/InterfaceImplementingRepository.php',
            self::FIXTURE_DIRECTORY . '/NonRepositoryClass.php',
            self::FIXTURE_DIRECTORY . '/TestNamespaceRepository.php',
            self::FIXTURE_DIRECTORY . '/VendorRepository.php',
        ], []);
    }

    protected function getRule(): Rule
    {
        return new NoThinFindWrapperRule(
            new ProjectNamespace('Acme', 'Acme\\Tests'),
            ServiceEntityRepository::class,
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
}
