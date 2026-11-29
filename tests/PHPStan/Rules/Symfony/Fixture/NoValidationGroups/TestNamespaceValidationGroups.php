<?php

declare(strict_types=1);

namespace Acme\Tests\Order\Application\Command\CreateOrder;

use Symfony\Component\Validator\Constraints as Assert;

final class TestNamespaceValidationGroups
{
    #[Assert\NotBlank(groups: ['create'])]
    public string $name = '';
}
