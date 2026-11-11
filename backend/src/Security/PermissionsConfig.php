<?php

namespace App\Security;

class PermissionConfig
{
    public const MODULE_MAGAZYN = 'magazyn';
    public const MODULE_PRODUKCJA = 'produkcja';
    public const MODULE_KADRY = 'kadry';
    public const MODULE_SYSTEM = 'system';
    public const MODULE_ZLECENIA = 'zlecenia';
    public const MODULE_PRODUKTY = 'produkty';
    public const MODULE_PRACOWNICY = 'pracownicy';

    public const LEVEL_NONE = 'none';
    public const LEVEL_READ = 'read';
    public const LEVEL_WRITE = 'write';
    public const LEVEL_FULL = 'full';

    public static array $levelsOrder = [
        self::LEVEL_NONE => 0,
        self::LEVEL_READ => 10,
        self::LEVEL_WRITE => 20,
        self::LEVEL_FULL => 30,
    ];
}
