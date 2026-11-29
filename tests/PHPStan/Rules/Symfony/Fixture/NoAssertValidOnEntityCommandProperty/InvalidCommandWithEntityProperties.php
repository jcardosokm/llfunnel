<?php

declare(strict_types=1);

namespace Acme\Fixture\Application\Command\CreateOrder;

use Doctrine\Common\Collections\Collection;
use Acme\Fixture\Application\Command\FixtureDto;
use Acme\Fixture\Domain\Entity\FixtureEntity;
use Acme\Fixture\Domain\Entity\UnmappedEntity;
use Symfony\Component\Validator\Constraints as Assert;

class InvalidCommandWithEntityProperties
{
    #[Assert\Valid]
    public FixtureEntity $directEntity;

    /** @var list<FixtureEntity> */
    #[Assert\Valid]
    public array $entityList;

    /** @var Collection<int, FixtureEntity> */
    #[Assert\Valid]
    public Collection $entityCollection;

    #[Assert\Valid]
    public FixtureEntity $phpDocOnlyEntity;

    #[Assert\Valid]
    public UnmappedEntity $unmappedEntity;

    /**
     * @param array<int, FixtureEntity> $promotedEntities
     */
    public function __construct(
        #[Assert\Valid]
        public ?FixtureEntity $nullableEntity,
        #[Assert\Valid]
        public array $promotedEntities,
        #[Assert\Valid]
        public FixtureEntity|FixtureDto $unionWithEntity,
    ) {
    }
}
