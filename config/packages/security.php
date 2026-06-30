<?php

declare(strict_types=1);

use Symfony\Component\DependencyInjection\Loader\Configurator\App;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;

return App::config([
    'security' => [
        'password_hashers' => [
            PasswordAuthenticatedUserInterface::class => 'auto',
        ],
        'providers' => [
            'users_in_memory' => [
                'memory' => [
                    'users' => [
                        'my-user' => [
                            'password' => 'pw',
                            'roles' => ['ROLE_USER']
                        ],
                    ]
                ],
            ],
        ],
        'firewalls' => [
            'main' => [
                'provider' => 'users_in_memory',
            ]
        ],
    ],
]);