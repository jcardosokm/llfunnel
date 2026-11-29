<?php

declare(strict_types=1);

namespace Acme\Order\Application\Command\CreateOrder;

use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Constraints\NotBlank;

#[Assert\Callback('validate', groups: ['create'])]
final class InvalidValidationGroups
{
    #[Assert\NotBlank(groups: ['create'])]
    public string $aliased = '';

    #[NotBlank(groups: ['update'])]
    public string $imported = '';

    #[Assert\NotBlank(
        message: 'Required',
        groups: ['create'],
    )]
    public string $multiline = '';

    #[Assert\NotBlank, Assert\Length(max: 50, groups: ['create'])]
    public string $groupedInAttributeList = '';

    public function __construct(#[Assert\NotBlank(groups: ['create'])] public readonly string $promoted = '')
    {
    }
}
