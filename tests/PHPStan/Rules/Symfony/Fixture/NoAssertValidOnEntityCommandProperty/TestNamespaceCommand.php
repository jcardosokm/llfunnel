<?php

declare(strict_types=1);

namespace Acme\Tests\Fixture\Application\Command;

use Acme\Fixture\Domain\Entity\FixtureEntity;
use Symfony\Component\Validator\Constraints as Assert;

readonly class TestNamespaceCommand
{
    public function __construct(#[Assert\Valid] public FixtureEntity $entity)
    {
    }
}
