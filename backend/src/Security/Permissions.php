<?php

namespace App\Security;

interface Permissions
{
    public const READ = 'read';
    public const MANAGE = 'manage';
    public const WRITE = 'write';
    public const FULL = 'full';
}
