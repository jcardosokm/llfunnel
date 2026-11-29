<?php

declare(strict_types=1);

namespace Vendor\Order\Application\Command\CreateOrder;

use Symfony\Component\Validator\Constraints as Assert;

final class VendorValidationGroups
{
    #[Assert\NotBlank(groups: ['create'])]
    public string $name = '';
}
