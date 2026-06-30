<?php

declare(strict_types=1);

namespace DScho\Spike\Tenant\DoctrineDBAL;

use Doctrine\DBAL\Driver;
use Doctrine\DBAL\Driver\API\ExceptionConverter;
use Doctrine\DBAL\Driver\Connection;
use Doctrine\DBAL\Driver\Middleware;
use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\ServerVersionProvider;
use Doctrine\DBAL\Tools\DsnParser;
use DScho\Spike\Tenant\TenantContext;

final readonly class TenantConnectionMiddleware implements Middleware
{
    public function __construct(
        private TenantContext $context,
    ) {
    }

    public function wrap(Driver $driver): Driver
    {
        $dsnParser = new DsnParser();

        // wrap() runs once, when the Connection service is first built.
        // No socket is opened here — connect() below is what actually fires,
        // and it fires lazily on first query.
        return new readonly class($driver, $this->context, $dsnParser) implements Driver {
            public function __construct(
                private Driver $wrapped,
                private TenantContext $context,
                private DsnParser $dsnParser,
            ) {
            }

            public function connect(array $params): Connection
            {
                $tenantConfig = $this->context->getConfig();

                return $this->wrapped->connect(array_merge($params, $this->dsnParser->parse($tenantConfig['url'])));
            }

            public function getDatabasePlatform(ServerVersionProvider $versionProvider): AbstractPlatform
            {
                return $this->wrapped->getDatabasePlatform($versionProvider);
            }

            public function getExceptionConverter(): ExceptionConverter
            {
                return $this->wrapped->getExceptionConverter();
            }
        };
    }
}