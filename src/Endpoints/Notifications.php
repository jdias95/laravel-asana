<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use Illuminate\Support\LazyCollection;
use JDias95\LaravelAsana\Data\MarkNotifications;
use JDias95\LaravelAsana\Data\Notification;
use JDias95\LaravelAsana\Endpoint;

final class Notifications extends Endpoint
{
    /**
     * @param  array{workspace: string, limit?: int}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, Notification>
     *
     * @see https://developers.asana.com/reference/getnotificationsforuser
     */
    public function getForUser(string $userGid, array $query, array $fields = []): LazyCollection
    {
        return $this->client->paginate(Notification::class, $this->path('/users/?/notifications', $userGid), $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{workspace: string, notification_gids: list<string>}  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/marknotificationsreadforuser
     */
    public function markReadForUser(string $userGid, array $data, array $fields = []): MarkNotifications
    {
        return $this->client->object(MarkNotifications::class, 'POST', $this->path('/users/?/notifications/markRead', $userGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  array{workspace: string, notification_gids: list<string>}  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/marknotificationsunreadforuser
     */
    public function markUnreadForUser(string $userGid, array $data, array $fields = []): MarkNotifications
    {
        return $this->client->object(MarkNotifications::class, 'POST', $this->path('/users/?/notifications/markUnread', $userGid), $this->options, data: $data, fields: $fields);
    }
}
