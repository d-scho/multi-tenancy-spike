<?php

declare(strict_types=1);

namespace DScho\Spike\EventHandling;

use Doctrine\DBAL\Connection;
use Psr\Clock\ClockInterface;
use Wwwision\SubscriptionEngine\Subscriber\Subscriber;
use Wwwision\SubscriptionEngine\Subscriber\Subscribers;
use Wwwision\SubscriptionEngine\Subscription\SubscriptionId;
use Wwwision\SubscriptionEngine\SubscriptionEngine;
use Wwwision\SubscriptionEngineDoctrine\DoctrineSubscriptionStore;

final readonly class SubscriptionEngineFactory
{
    public function __construct(
        private EventStore $eventStore,
        private Connection $connection,
        private ClockInterface $clock,
        private string $tableName,
    ) {
    }

    /**
     * @return SubscriptionEngine<object>
     */
    public function create(): SubscriptionEngine
    {
        return new SubscriptionEngine(
            $this->eventStore,
            new DoctrineSubscriptionStore(
                $this->connection,
                $this->tableName,
                $this->clock,
            ),
            Subscribers::fromArray([
                Subscriber::create(
                    id: SubscriptionId::fromString('foo'),
                    handler: static fn () => null,
                ),
            ]),
        );
    }
}