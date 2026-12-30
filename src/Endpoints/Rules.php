<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use JDias95\LaravelAsana\Data\RuleTrigger;
use JDias95\LaravelAsana\Endpoint;

final class Rules extends Endpoint
{
    /**
     * @param  array{resource: string, action_data: array<array-key, mixed>}  $data
     *
     * @see https://developers.asana.com/reference/triggerrule
     */
    public function trigger(string $ruleTriggerGid, array $data): RuleTrigger
    {
        return $this->client->object(RuleTrigger::class, 'POST', $this->path('/rule_triggers/?/run', $ruleTriggerGid), $this->options, data: $data);
    }
}
