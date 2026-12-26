<?php

namespace App\Domain\Repository;

use App\Domain\Exception\EntityNotFoundException;
use App\Entity\Employee;
use App\Infrastructure\Doctrine\Filter\Filters;

interface EmployeeRepositoryInterface
{
    /**
     * @throws EntityNotFoundException
     */
    public function get(string $uuid): Employee;

    /**
     * @return Employee[]
     */
    public function getList(Filters $filters, int $offset, int $pageSize): array;

    public function countByFilters(Filters $filters): int;
}
