<?php

declare(strict_types=1);

use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

return function (ContainerConfigurator $container) {
    $container->parameters()
        ->set('app.tenants', [
            'foo' => [
                'url' => 'mysql://root:root@db/db',
            ],
            'bar' => [
                'url' => 'mysql://root:root@db/db2',
            ],
        ]);
};