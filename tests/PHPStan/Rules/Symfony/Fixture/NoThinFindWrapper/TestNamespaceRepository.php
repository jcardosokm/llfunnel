<?php

declare(strict_types=1);

namespace Acme\Tests\Unit\User\Infrastructure\Persistence\Doctrine\Repository;

use Doctrine\Persistence\ManagerRegistry;
use Llfunnel\Tests\PHPStan\Rules\Symfony\Fixture\NoThinFindWrapper\ServiceEntityRepository;
use Llfunnel\Tests\PHPStan\Rules\Symfony\Fixture\NoThinFindWrapper\User;

/**
 * @extends ServiceEntityRepository<User>
 */
final class TestNamespaceRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    public function findByIdWrapper(int $id): ?User
    {
        return $this->find($id);
    }
}
