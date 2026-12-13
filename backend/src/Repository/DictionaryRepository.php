<?php

declare(strict_types=1);

namespace App\Infrastructure\Doctrine\Repository;

use App\Domain\Entity\Dictionary;
use App\Domain\Exception\EntityNotFoundException;
use App\Domain\Repository\DictionaryRepositoryInterface;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Dictionary>
 */
class DictionaryRepository extends ServiceEntityRepository implements DictionaryRepositoryInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Dictionary::class);
    }

    public function getById(int $id): Dictionary
    {
        $dictionary = $this->find($id);

        if (!$dictionary instanceof Dictionary) {
            throw new EntityNotFoundException(sprintf('Dictionary #%d not found', $id));
        }

        return $dictionary;
    }

    public function findOne(string $type, string $key, bool $includeDeleted = false): Dictionary
    {
        $dictionary = $this->findOneOrNull($type, $key, $includeDeleted);

        if (!$dictionary instanceof Dictionary) {
            throw new EntityNotFoundException(sprintf('Dictionary "%s:%s" not found', $type, $key));
        }

        return $dictionary;
    }

    public function findOneOrNull(string $type, string $key, bool $includeDeleted = true): ?Dictionary
    {
        $criteria = [
            'type' => $type,
            'key' => $key,
        ];

        if (!$includeDeleted) {
            $criteria['deleted'] = false;
        }

        return $this->findOneBy($criteria);
    }

    public function findMultiple(string $type, array $keys, bool $includeDeleted = false): array
    {
        if ($keys === []) {
            return [];
        }

        $qb = $this->createQueryBuilder('d')
            ->andWhere('d.type = :type')
            ->andWhere('d.key IN (:keys)')
            ->setParameter('type', $type)
            ->setParameter('keys', array_values($keys))
            ->orderBy('d.order', 'ASC')
            ->addOrderBy('d.name', 'ASC');

        if (!$includeDeleted) {
            $qb->andWhere('d.deleted = :deleted')
                ->setParameter('deleted', false);
        }

        return $qb->getQuery()->getResult();
    }

    public function findAllActive(?string $type = null): array
    {
        $qb = $this->createQueryBuilder('d')
            ->andWhere('d.deleted = :deleted')
            ->setParameter('deleted', false)
            ->orderBy('d.order', 'ASC')
            ->addOrderBy('d.name', 'ASC');

        if ($type !== null && $type !== '') {
            $qb->andWhere('d.type = :type')
                ->setParameter('type', $type);
        }

        return $qb->getQuery()->getResult();
    }

    public function findByName(string $name, ?string $type = null): Dictionary
    {
        $criteria = [
            'name' => $name,
            'deleted' => false,
        ];

        if ($type !== null) {
            $criteria['type'] = $type;
        }

        $dictionary = $this->findOneBy($criteria);

        if (!$dictionary instanceof Dictionary) {
            throw new EntityNotFoundException(sprintf('Dictionary with name "%s" not found', $name));
        }

        return $dictionary;
    }

    public function save(Dictionary $dictionary, bool $flush = false): void
    {
        $this->getEntityManager()->persist($dictionary);

        if ($flush) {
            $this->flush();
        }
    }

    public function flush(): void
    {
        $this->getEntityManager()->flush();
    }
}