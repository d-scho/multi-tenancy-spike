<?php

declare(strict_types=1);

use Doctrine\DBAL\Connection;
use DScho\Spike\EventHandling\EventStore;
use DScho\Spike\EventHandling\SubscriptionEngineFactory;
use DScho\Spike\Tenant\DoctrineDBAL\TenantConnectionFactory;
use Psr\Clock\ClockInterface;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Wwwision\SubscriptionEngine\SubscriptionEngine;
use function Symfony\Component\DependencyInjection\Loader\Configurator\inline_service;
use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

return static function (ContainerConfigurator $configurator) {
    $services = $configurator->services();

    $services
        ->set(EventStore::class)
        ->args([
            '$connection' => inline_service(Connection::class)
                ->factory([service(TenantConnectionFactory::class), 'create']),
            '$eventTableName' => 'events',
        ])->lazy();

    $services->set(SubscriptionEngineFactory::class)
        ->args([
            '$eventStore' => service(EventStore::class),
            '$connection' => inline_service(Connection::class)
                ->factory([service(TenantConnectionFactory::class), 'create']),
            '$clock' => service(ClockInterface::class),
            '$tableName' => 'subscriptions',
        ])->lazy();

    // once event handlers can issue events themselves, the engine might be made lazy to avoid
    // the circular dependency of engine -> handler -> engine -> ...
    $services
        ->set(SubscriptionEngine::class)
        ->factory([
            service(SubscriptionEngineFactory::class),
            'create',
        ]);
};