<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use Illuminate\Support\LazyCollection;
use JDias95\LaravelAsana\Data\AuditLogEvent;
use JDias95\LaravelAsana\Endpoint;

final class AuditLog extends Endpoint
{
    /**
     * @param  array{
     *     start_at?: \DateTimeInterface|string,
     *     end_at?: \DateTimeInterface|string,
     *     event_type?: string,
     *     actor_type?: 'user'|'asana'|'asana_support'|'anonymous'|'external_administrator',
     *     actor_gid?: string,
     *     resource_gid?: string,
     *     limit?: int,
     * }  $query
     * @return LazyCollection<int, AuditLogEvent>
     *
     * @see https://developers.asana.com/reference/getauditlogevents
     */
    public function getEvents(string $workspaceGid, array $query = []): LazyCollection
    {
        return $this->client->paginate(AuditLogEvent::class, $this->path('/workspaces/?/audit_log_events', $workspaceGid), $this->options, query: $query, untilEmpty: true);
    }
}
