<?php

namespace App\Security;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS | Attribute::TARGET_METHOD | Attribute::IS_REPEATABLE)]
class Security
{
    public function __construct(
        public string $module,
        public string $permission
    ) {
    }
}
