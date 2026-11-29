<?php

declare(strict_types=1);

namespace Acme\User\Infrastructure\Persistence\Doctrine\Repository;

use Doctrine\Persistence\ManagerRegistry;
use Llfunnel\Tests\PHPStan\Rules\Symfony\Fixture\NoThinFindWrapper\ServiceEntityRepository;
use Llfunnel\Tests\PHPStan\Rules\Symfony\Fixture\NoThinFindWrapper\User;
use Llfunnel\Tests\PHPStan\Rules\Symfony\Fixture\NoThinFindWrapper\UserLoaderInterface;

/**
 * @extends ServiceEntityRepository<User>
 */
final class InterfaceImplementingRepository extends ServiceEntityRepository implements UserLoaderInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    public function loadUserByIdentifier(string $identifier): ?User
    {
        return $this->findOneBy(['email' => $identifier]);
    }
}
