<?php

declare(strict_types=1);

namespace Acme\User\Infrastructure\Persistence\Doctrine\Repository;

final class NonRepositoryClass
{
    public function findByEmail(string $email): ?object
    {
        return $this->findOneBy(['email' => $email]);
    }

    /**
     * @param array<string, mixed> $criteria
     */
    public function findOneBy(array $criteria): ?object
    {
        return $criteria === [] ? null : (object) $criteria;
    }
}
