<?php

declare(strict_types=1);

namespace Acme\Fixture\Application\Command;

use Acme\Fixture\Domain\Entity\FixtureEntity;
use Symfony\Component\Validator\Constraints as Assert;

readonly class FixtureDto
{
    public function __construct(public FixtureEntity $entity, #[Assert\NotBlank] public string $label)
    {
    }
}
