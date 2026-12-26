<?php

declare(strict_types=1);

namespace App\Application\Cqrs\QueryParams\Dictionary;

final readonly class DictionaryParams
{
    public function __construct(
        public ?string $type = null,
    ) {
    }
}
