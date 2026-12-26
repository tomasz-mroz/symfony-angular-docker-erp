<?php

namespace App\Application\Cqrs\CommandHandler\Employee;

use App\Application\Cqrs\Command\Employee\CreateEmployee;
use App\Domain\PersistenceInterface;
use App\Domain\Repository\DictionaryRepositoryInterface;
use App\Entity\Dictionary;
use App\Entity\Employee;
use DateTimeImmutable;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
class CreateEmployeeHandler
{
    public function __construct(
        private PersistenceInterface $persistence,
        private DictionaryRepositoryInterface $dictionaryRepository,
    ) {
    }

    public function __invoke(CreateEmployee $command): void
    {
        $employee = new Employee();
        $employee->setUuid($command->getUuid());

        $status = $this->dictionaryRepository->findOne(Dictionary::EMPLOYEE_STATUS, Dictionary::EMPLOYEE_STATUS_NEW);
        $employee->setStatus($status);

        $employee->setFirstName($command->getFirstName());
        $employee->setLastName($command->getLastName());
        $employee->setEmail($command->getEmail());
        $employee->setRole($command->getRole());
        $employee->setCreatedAt(new DateTimeImmutable());
        $employee->setCreatedBy($command->getCreatedBy());

        $this->persistence->persist($employee);
        $this->persistence->flush();
    }
}
