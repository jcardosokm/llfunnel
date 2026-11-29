<?php

declare(strict_types=1);

namespace Acme\Order\Domain\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
readonly class ReadonlyEntity
{
}
