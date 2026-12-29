<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use JDias95\LaravelAsana\Data\UserTaskList;
use JDias95\LaravelAsana\Endpoint;

final class UserTaskLists extends Endpoint
{
    /**
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/getusertasklist
     */
    public function get(string $userTaskListGid, array $fields = []): UserTaskList
    {
        return $this->client->object(UserTaskList::class, 'GET', $this->path('/user_task_lists/?', $userTaskListGid), $this->options, fields: $fields);
    }

    /**
     * @param  array{workspace: string}  $query
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/getusertasklistforuser
     */
    public function getForUser(string $userGid, array $query, array $fields = []): UserTaskList
    {
        return $this->client->object(UserTaskList::class, 'GET', $this->path('/users/?/user_task_list', $userGid), $this->options, query: $query, fields: $fields);
    }
}
