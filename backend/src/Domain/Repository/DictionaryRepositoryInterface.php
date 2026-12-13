<?php

declare(strict_types=1);

namespace App\Domain\Repository;

use App\Domain\Entity\Dictionary;
use App\Domain\Exception\EntityNotFoundException;

interface DictionaryRepositoryInterface
{
    /**
     * @throws EntityNotFoundException
     */
    public function getById(int $id): Dictionary;

    /**
     * @throws EntityNotFoundException
     */
    public function findOne(string $type, string $key, bool $includeDeleted = false): Dictionary;

    public function findOneOrNull(string $type, string $key, bool $includeDeleted = true): ?Dictionary;

    /**
     * @param string[] $keys
     * @return Dictionary[]
     */
    public function findMultiple(string $type, array $keys, bool $includeDeleted = false): array;

    /**
     * @return Dictionary[]
     */
    public function findAllActive(?string $type = null): array;

    /**
     * @throws EntityNotFoundException
     */
    public function findByName(string $name, ?string $type = null): Dictionary;

    public function save(Dictionary $dictionary, bool $flush = false): void;

    public function flush(): void;
}