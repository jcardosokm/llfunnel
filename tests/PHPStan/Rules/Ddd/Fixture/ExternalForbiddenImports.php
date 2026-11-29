<?php

declare(strict_types=1);

namespace Vendor\Package\Domain\Entity;

use ApiPlatform\Metadata\ApiProperty;

class ExternalForbiddenImports
{
    public function useImports(ApiProperty $property): ApiProperty
    {
        return $property;
    }
}
