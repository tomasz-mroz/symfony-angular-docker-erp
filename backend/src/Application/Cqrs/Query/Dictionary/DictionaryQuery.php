<?php

declare(strict_types=1);

namespace App\Application\Cqrs\Query\Dictionary;

use App\Application\Cqrs\QueryParams\Dictionary\DictionaryParams;
use App\Domain\Entity\Dictionary as DictionaryEntity;
use App\Domain\Repository\DictionaryRepositoryInterface;

final readonly class DictionaryQuery
{
    public function __construct(
        private DictionaryRepositoryInterface $dictionaryRepository,
    ) {
    }

    /**
     * @return DictionaryEntity[]
     */
    public function query(DictionaryParams $params): array
    {
        return $this->dictionaryRepository->findAllActive($params->type);
    }
}