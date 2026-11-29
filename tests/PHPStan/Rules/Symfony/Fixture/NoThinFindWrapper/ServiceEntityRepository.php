<?php

declare(strict_types=1);

namespace Llfunnel\Tests\PHPStan\Rules\Symfony\Fixture\NoThinFindWrapper;

use Doctrine\ORM\EntityRepository;

/**
 * @template T of object
 * @extends EntityRepository<T>
 */
class ServiceEntityRepository extends EntityRepository
{
}
