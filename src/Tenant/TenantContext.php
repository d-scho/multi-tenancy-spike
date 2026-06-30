<?php

declare(strict_types=1);

namespace DScho\Spike\Tenant;

final class TenantContext
{
    private ?array $config = null;

    public function setConfig(array $tenantConfig): void
    {
        $this->config = $tenantConfig;
    }

    public function getConfig(): array
    {
        if ($this->config === null) {
            throw new \RuntimeException('Tenant context has not been set yet for this request.');
        }

        return $this->config;
    }
}