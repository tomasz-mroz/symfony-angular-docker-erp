<?php

namespace App\Application\Cqrs\Query;

use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\Yaml\Yaml;

class GetPermissionsConfigQuery
{
    private array $config;

    public function __construct(
        KernelInterface $kernel
    ) {
        $configPath = $kernel->getProjectDir() . '/config/permissions.yaml';
        $this->config = file_exists($configPath) ? Yaml::parseFile($configPath) : [];
    }

    public function handle(): array
    {
        return $this->config;
    }
}
