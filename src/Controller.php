<?php

namespace DScho\Spike;

use DScho\Spike\EventHandling\EventStore;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Wwwision\SubscriptionEngine\SubscriptionEngine;

#[Route('/')]
final readonly class Controller
{
    public function __invoke(
        EventStore $eventStore,
        SubscriptionEngine $subscriptionEngine,
    ): Response {
        $eventStore->setup();
        $subscriptionEngine->setup();
        $subscriptionEngine->boot();

        $event = new \stdClass();
        $event->property = '123';
        $eventStore->append($event);

        $subscriptionEngine->catchUpActive();

        return new Response('foo');
    }
}