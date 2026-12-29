<?php

namespace JDias95\LaravelAsana;

use Illuminate\Support\Collection;
use JDias95\LaravelAsana\Data\Event;

/** One page of an event feed. Pass "sync" to the next call to get what happened after it. */
final readonly class EventPage
{
    /** @param  Collection<int, Event>  $events */
    public function __construct(
        public Collection $events,

        public string $sync,

        /** More events are waiting. */
        public bool $hasMore,

        /** Asana cannot say what changed, because there was no sync token or it expired. Read everything again, then continue from "sync". */
        public bool $needsFullSync,
    ) {}
}
