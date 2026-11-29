<?php

declare(strict_types=1);

namespace Llfunnel\Tests\PHPStan\Rules\Symfony\Fixture\NoThinFindWrapper;

interface UserLoaderInterface
{
    public function loadUserByIdentifier(string $identifier): ?User;
}
