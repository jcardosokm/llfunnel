<?php

declare(strict_types=1);

namespace Acme\User\Infrastructure\Persistence\Doctrine\Repository;

use Doctrine\Persistence\ManagerRegistry;
use Llfunnel\Tests\PHPStan\Rules\Symfony\Fixture\NoThinFindWrapper\ServiceEntityRepository;
use Llfunnel\Tests\PHPStan\Rules\Symfony\Fixture\NoThinFindWrapper\User;

/**
 * @extends ServiceEntityRepository<User>
 */
final class ThinFindWrapperRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    public function findByIdWrapper(int $id): ?User
    {
        return $this->find($id);
    }

    public function findByEmailWrapper(string $email): ?User
    {
        return $this->findOneBy(['email' => $email]);
    }

    /**
     * @return array<int, User>
     */
    public function findAllActiveWrapper(): array
    {
        return $this->findBy(['active' => true]);
    }

    public function existsByEmail(string $email): bool
    {
        return $this->findOneBy(['email' => $email]) !== null;
    }

    public function requireByEmail(string $email): User
    {
        $user = $this->findOneBy(['email' => $email]);

        return $user ?? throw new \RuntimeException('User not found.');
    }

    /**
     * @return list<User>
     */
    public function findActiveList(): array
    {
        return array_values($this->findBy(['active' => true]));
    }

    /**
     * @return list<User>
     */
    public function findWithDocNarrowing(): array
    {
        /** @var list<User> $users */
        $users = $this->findBy(['active' => true]);

        return $users;
    }
}
