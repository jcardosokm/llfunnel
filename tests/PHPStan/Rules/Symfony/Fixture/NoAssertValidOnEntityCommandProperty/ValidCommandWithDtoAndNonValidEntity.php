<?php

declare(strict_types=1);

namespace Acme\Fixture\Application\Command\CreateOrder;

use Acme\Fixture\Application\Command\FixtureDto;
use Acme\Fixture\Domain\Entity\FixtureEntity;
use Symfony\Component\Validator\Constraints as Assert;

readonly class ValidCommandWithDtoAndNonValidEntity
{
    /**
     * @param list<FixtureEntity> $entities
     * @param list<FixtureDto>|null $dtos
     * @param array<int, mixed> $untypedArray
     */
    public function __construct(
        public FixtureEntity $entity,
        public array $entities,
        #[Assert\Valid]
        public FixtureDto $dto,
        #[Assert\Valid]
        public ?array $dtos = null,
        #[Assert\Valid]
        public array $untypedArray = [],
    ) {
    }
}
