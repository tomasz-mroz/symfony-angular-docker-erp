<?php

namespace App\Repository;

use App\Domain\Exception\EntityNotFoundException;
use App\Domain\Repository\EmployeeRepositoryInterface;
use App\Entity\Employee;
use App\Infrastructure\Doctrine\Filter\Filters;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;
use Ramsey\Uuid\UuidInterface;

/**
 * @extends ServiceEntityRepository<Employee>
 */
class EmployeeRepository extends ServiceEntityRepository implements EmployeeRepositoryInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Employee::class);
    }

    public function save(Employee $employee, bool $flush = false): void
    {
        $this->getEntityManager()->persist($employee);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Employee $employee, bool $flush = false): void
    {
        $this->getEntityManager()->remove($employee);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function get(string $uuid): Employee
    {
        return $this->find($uuid) ?? throw new EntityNotFoundException();
    }

    public function findByUuid(UuidInterface $uuid): ?Employee
    {
        return $this->find($uuid);
    }

    public function findByEmail(string $email): ?Employee
    {
        return $this->findOneBy(['email' => $email]);
    }

    /**
     * @return Employee[]
     */
    public function findAllOrderedByLastName(): array
    {
        return $this->createQueryBuilder('e')
            ->orderBy('e.lastName', 'ASC')
            ->addOrderBy('e.firstName', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function getList(Filters $filters, int $offset, int $pageSize): array
    {
        return $this->createFilteredQueryBuilder($filters)
            ->addOrderBy('e.lastName', 'ASC')
            ->addOrderBy('e.firstName', 'ASC')
            ->setFirstResult($offset)
            ->setMaxResults($pageSize)
            ->getQuery()
            ->getResult();
    }

    public function countByFilters(Filters $filters): int
    {
        return (int) $this->createFilteredQueryBuilder($filters)
            ->select('COUNT(e)')
            ->getQuery()
            ->getSingleScalarResult();
    }

    private function createFilteredQueryBuilder(Filters $filters): QueryBuilder
    {
        $qb = $this->createQueryBuilder('e');
        // TODO: nałóż $filters na $qb

        return $qb;
    }
}
