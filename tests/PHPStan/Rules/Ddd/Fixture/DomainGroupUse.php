<?php

declare(strict_types=1);

namespace Acme\Order\Domain\Service;

use Acme\Clinic\Infrastructure\Doctrine\{Repository\ClinicRepository};

class DomainGroupUse
{
    public function useImports(ClinicRepository $repository): ClinicRepository
    {
        return $repository;
    }
}
