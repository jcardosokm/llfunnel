<?php

declare(strict_types=1);

namespace Llfunnel\Tests\PHPStan\Rules\Symfony\Fixture\NoValidationGroups;

use Attribute;

#[Attribute(Attribute::TARGET_PROPERTY | Attribute::TARGET_PARAMETER)]
final readonly class CustomAttributeWithGroups
{
    /**
     * @param list<string> $groups
     */
    public function __construct(public array $groups = [])
    {
    }
}
