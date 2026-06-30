<?php

declare(strict_types=1);

namespace DScho\Spike\Middleware;

use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpKernel\Event\RequestEvent;

#[AsEventListener]
final readonly class TenantDatabaseMiddleware
{
    public function __invoke(RequestEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        dd($event->getRequest());
    }
}