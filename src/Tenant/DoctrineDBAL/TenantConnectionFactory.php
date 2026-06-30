<?php

declare(strict_types=1);

namespace DScho\Spike\Tenant\DoctrineDBAL;

use Doctrine\DBAL\Configuration;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\DriverManager;

class TenantConnectionFactory
{
    public function __construct(
        private TenantConnectionMiddleware $middleware,
    ) {
    }

    public function create(): Connection
    {
        $config = new Configuration();
        $config->setMiddlewares([$this->middleware]);

        // 'driver' just needs to pick the right base driver class —
        // everything else gets overridden by the middleware at connect() time.
        return DriverManager::getConnection(['driver' => 'pdo_mysql'], $config);
    }
}