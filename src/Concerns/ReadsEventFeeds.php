<?php

namespace JDias95\LaravelAsana\Concerns;

use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use JDias95\LaravelAsana\Data\Event;
use JDias95\LaravelAsana\Endpoints\Events;
use JDias95\LaravelAsana\EventPage;
use JDias95\LaravelAsana\Exceptions\AsanaException;

/** @mixin Events */
trait ReadsEventFeeds
{
    /**
     * What happened to a task, project or other resource. Leave out $sync the first time.
     *
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/getevents
     */
    public function getForResource(string $resourceGid, ?string $sync = null, array $fields = []): EventPage
    {
        return $this->page('/events', ['resource' => $resourceGid, 'sync' => $sync], $fields);
    }

    /**
     * What happened in a whole workspace. Leave out $sync the first time.
     *
     * @see https://developers.asana.com/reference/getworkspaceevents
     */
    public function getForWorkspace(string $workspaceGid, ?string $sync = null): EventPage
    {
        return $this->page($this->path('/workspaces/?/events', $workspaceGid), ['sync' => $sync]);
    }

    /**
     * @param  array<string, mixed>  $query
     * @param  list<string>  $fields
     */
    private function page(string $uri, array $query, array $fields = []): EventPage
    {
        try {
            $page = $this->client->send('GET', $uri, $this->options, $query, fields: $fields);
        } catch (AsanaException $exception) {
            return $this->freshPage($exception);
        }

        return new EventPage(
            Event::collect(Arr::get($page, 'data')),
            (string) Arr::get($page, 'sync'),
            hasMore: Arr::get($page, 'has_more') === true,
            needsFullSync: false,
        );
    }

    /** Asana answers a missing or expired sync token with an error that holds a new one. */
    private function freshPage(AsanaException $exception): EventPage
    {
        $sync = $exception->response?->status() === 412 ? $exception->response->json('sync') : null;

        if (! is_string($sync)) {
            throw $exception;
        }

        return new EventPage(Collection::make(), $sync, hasMore: false, needsFullSync: true);
    }
}
