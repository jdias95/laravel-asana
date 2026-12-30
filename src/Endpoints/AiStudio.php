<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace Asana\Endpoints;

use Asana\Data\AiStudioRun;
use Asana\Data\AiStudioSeat;
use Asana\Endpoint;
use Illuminate\Support\LazyCollection;

final class AiStudio extends Endpoint
{
    /**
     * @param  array{
     *     start_at?: \DateTimeInterface|string,
     *     end_at?: \DateTimeInterface|string,
     *     division_gid?: string,
     *     limit?: int,
     * }  $query
     * @return LazyCollection<int, AiStudioRun>
     *
     * @see https://developers.asana.com/reference/getaistudioruns
     */
    public function getRuns(string $workspaceGid, array $query = []): LazyCollection
    {
        return $this->client->paginate(AiStudioRun::class, $this->path('/workspaces/?/ai_studio/runs', $workspaceGid), $this->options, query: $query);
    }

    /**
     * @param  array{state?: 'active'|'revoked', division_gid?: string, limit?: int}  $query
     * @return LazyCollection<int, AiStudioSeat>
     *
     * @see https://developers.asana.com/reference/getaistudioseats
     */
    public function getSeats(string $workspaceGid, array $query = []): LazyCollection
    {
        return $this->client->paginate(AiStudioSeat::class, $this->path('/workspaces/?/ai_studio/seats', $workspaceGid), $this->options, query: $query);
    }
}
