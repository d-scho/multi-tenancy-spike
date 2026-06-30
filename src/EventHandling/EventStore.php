<?php

declare(strict_types=1);

namespace DScho\Spike\EventHandling;

use Doctrine\DBAL\Connection;
use Wwwision\DCBEventStore\Event\Event;
use Wwwision\DCBEventStore\Event\EventData;
use Wwwision\DCBEventStore\Event\EventMetadata;
use Wwwision\DCBEventStore\Event\EventType;
use Wwwision\DCBEventStore\Event\Tags;
use Wwwision\DCBEventStore\Query\Query;
use Wwwision\DCBEventStore\ReadOptions;
use Wwwision\DCBEventStore\SequencedEvent\SequencePosition;
use Wwwision\DCBEventStoreDoctrine\DoctrineEventStore;
use Wwwision\DCBEventStoreDoctrine\DoctrineEventStoreConfiguration;
use Wwwision\SubscriptionEngine\EventStore\EventStoreAdapter;
use Wwwision\SubscriptionEngine\Subscription\Position as SubscriptionEnginePosition;

/**
 * @implements EventStoreAdapter<object>
 */
final readonly class EventStore implements EventStoreAdapter
{
    private DoctrineEventStore $eventStoreBackend;

    public function __construct(
        Connection $connection,
        string $eventTableName,
    ) {
        $this->eventStoreBackend = new DoctrineEventStore(
            DoctrineEventStoreConfiguration::create(
                $connection,
                $eventTableName,
            ),
        );
    }

    public function setup(): void
    {
        $this->eventStoreBackend->setup();
    }

    public function append(object $event): void
    {
        $this->eventStoreBackend->append(
            Event::create(
                EventType::fromString('foo'),
                EventData::fromString(json_encode($event)),
                Tags::fromArray([]),
                EventMetadata::none(),
            ),
        );
    }

    public function read(SubscriptionEnginePosition $startPosition): iterable
    {
        $eventStream = $this->eventStoreBackend->read(
            Query::all(),
            ReadOptions::create($startPosition->value > 0 ? SequencePosition::fromInteger($startPosition->value) : null),
        );

        foreach ($eventStream as $eventEnvelope) {
            yield (object) array_merge(json_decode($eventEnvelope->event->data->value, true), ['pos' => $eventEnvelope->position->value]);
        }
    }

    public function lastPosition(): SubscriptionEnginePosition
    {
        return SubscriptionEnginePosition::fromInteger(
            $this->eventStoreBackend->read(
                Query::all(),
                ReadOptions::create(backwards: true),
            )->first()?->sequenceNumber->value ?? 0,
        );
    }

    public function eventPosition(object $event): SubscriptionEnginePosition
    {
        return SubscriptionEnginePosition::fromInteger($event->pos);
    }
}