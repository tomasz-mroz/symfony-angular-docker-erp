<?php

namespace App\Application\Cqrs\Query\Employee;

use App\Application\Cqrs\QueryParams\Employee\GetEmployeeListParams;
use App\Application\Cqrs\QueryResult\CountedResult;
use App\Domain\Repository\EmployeeRepositoryInterface;

class GetEmployeeList
{
    public function __construct(
        private readonly EmployeeRepositoryInterface $employeeRepository,
    ) {
    }

    public function query(GetEmployeeListParams $params): CountedResult|array
    {
        $filters = $params->getFilters();

        $employees = $this->employeeRepository->getList(
            $filters,
            $params->getOffset(),
            $params->getPageSize(),
        );

        if ($params->isDisableCount()) {
            return $employees;
        }

        return new CountedResult(
            $this->employeeRepository->countByFilters($filters),
            $employees,
        );
    }
}
