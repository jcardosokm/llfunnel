<?php

declare(strict_types=1);

namespace Acme\Order\Application\Command\CreateOrder;

use Llfunnel\Tests\PHPStan\Rules\Symfony\Fixture\NoValidationGroups\CustomAttributeWithGroups;
use Llfunnel\Tests\PHPStan\Rules\Symfony\Fixture\NoValidationGroups\CustomGroupsAttribute;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Constraints\NotBlank;

final class ValidValidationAttributes
{
    #[Assert\NotBlank]
    #[Assert\Length(min: 2, max: 50)]
    public string $aliased = '';

    #[NotBlank(message: 'Required')]
    #[CustomGroupsAttribute(groups: ['read'])]
    #[CustomAttributeWithGroups(groups: ['create'])]
    public string $otherAttributes = '';
}
