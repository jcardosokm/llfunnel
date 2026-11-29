<?php

declare(strict_types=1);

namespace Acme\Fixture\Infrastructure\ApiPlatform\Resource\Request;

use Acme\Fixture\Domain\Entity\FixtureEntity;
use Symfony\Component\Validator\Constraints as Assert;

readonly class DtoOutsideCommandNamespace
{
    public function __construct(#[Assert\Valid] public FixtureEntity $entity)
    {
    }
}
