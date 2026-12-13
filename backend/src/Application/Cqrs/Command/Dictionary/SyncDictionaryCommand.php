<?php

declare(strict_types=1);

namespace App\Application\Cqrs\Command\Dictionary;

use App\Domain\Entity\Dictionary;
use App\Domain\Repository\DictionaryRepositoryInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:dictionary:sync',
    description: 'Synchronizes dictionary entries from configuration into database',
)]
final class SyncDictionaryCommand extends Command
{
    /**
     * @param array<string, list<array<string, mixed>>> $dictionariesConfig
     */
    public function __construct(
        private DictionaryRepositoryInterface $dictionaryRepository,
        private array $dictionariesConfig,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $processed = 0;

        foreach ($this->dictionariesConfig as $type => $items) {
            if (!is_string($type) || !is_array($items)) {
                continue;
            }

            foreach ($items as $index => $item) {
                $key = (string) ($item['key'] ?? '');
                $name = (string) ($item['name'] ?? '');

                if ($key === '' || $name === '') {
                    continue;
                }

                $order = isset($item['order']) ? (int) $item['order'] : ($index + 1) * 10;
                $color = isset($item['color']) ? (string) $item['color'] : null;
                $valueType = isset($item['value_type']) ? (string) $item['value_type'] : null;
                $secured = (bool) ($item['secured'] ?? false);
                $note = isset($item['note']) ? (string) $item['note'] : null;

                $existing = $this->dictionaryRepository->findOneOrNull($type, $key, includeDeleted: true);

                if ($existing instanceof Dictionary) {
                    if ($existing->isSecured()) {
                        continue;
                    }

                    $existing->setName($name);
                    $existing->setOrder($order);
                    $existing->setColor($color);
                    $existing->setValueType($valueType);
                    $existing->setNote($note);
                    $existing->setDeleted(false);
                } else {
                    $dictionary = new Dictionary(
                        type: $type,
                        key: $key,
                        name: $name,
                        order: $order,
                        color: $color,
                        valueType: $valueType,
                        secured: $secured,
                        note: $note,
                    );
                    $this->dictionaryRepository->save($dictionary);
                }

                ++$processed;
            }
        }

        $this->dictionaryRepository->flush();
        $io->success(sprintf('Synchronized %d dictionary entries.', $processed));

        return Command::SUCCESS;
    }
}