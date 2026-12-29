<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use Illuminate\Support\LazyCollection;
use JDias95\LaravelAsana\Data\Story;
use JDias95\LaravelAsana\Endpoint;

final class Stories extends Endpoint
{
    /**
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/getstory
     */
    public function get(string $storyGid, array $fields = []): Story
    {
        return $this->client->object(Story::class, 'GET', $this->path('/stories/?', $storyGid), $this->options, fields: $fields);
    }

    /**
     * @param  array{
     *     text?: string,
     *     html_text?: string,
     *     is_pinned?: bool,
     *     sticker_name?: 'green_checkmark'|'people_dancing'|'dancing_unicorn'|'heart'|'party_popper'|'people_waving_flags'|'splashing_narwhal'|'trophy'|'yeti_riding_unicorn'|'celebrating_people'|'determined_climbers'|'phoenix_spreading_love',
     *     reactions?: list<array{emoji: string, reacted: bool}>,
     * }  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/updatestory
     */
    public function update(string $storyGid, array $data, array $fields = []): Story
    {
        return $this->client->object(Story::class, 'PUT', $this->path('/stories/?', $storyGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @see https://developers.asana.com/reference/deletestory
     */
    public function delete(string $storyGid): void
    {
        $this->client->send('DELETE', $this->path('/stories/?', $storyGid), $this->options);
    }

    /**
     * @param  array{
     *     limit?: int,
     *     created_after?: \DateTimeInterface|string,
     *     resource_subtype?: 'comment_added',
     *     sort_ascending?: bool,
     * }  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, Story>
     *
     * @see https://developers.asana.com/reference/getstoriesfortask
     */
    public function getForTask(string $taskGid, array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(Story::class, $this->path('/tasks/?/stories', $taskGid), $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{
     *     text?: string,
     *     html_text?: string,
     *     is_pinned?: bool,
     *     sticker_name?: 'green_checkmark'|'people_dancing'|'dancing_unicorn'|'heart'|'party_popper'|'people_waving_flags'|'splashing_narwhal'|'trophy'|'yeti_riding_unicorn'|'celebrating_people'|'determined_climbers'|'phoenix_spreading_love',
     *     parent_comment?: string,
     * }  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/createstoryfortask
     */
    public function createForTask(string $taskGid, array $data, array $fields = []): Story
    {
        return $this->client->object(Story::class, 'POST', $this->path('/tasks/?/stories', $taskGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  array{
     *     limit?: int,
     *     created_after?: \DateTimeInterface|string,
     *     resource_subtype?: 'comment_added',
     *     sort_ascending?: bool,
     * }  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, Story>
     *
     * @see https://developers.asana.com/reference/getstoriesforrecord
     */
    public function getForRecord(string $recordGid, array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(Story::class, $this->path('/records/?/stories', $recordGid), $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{
     *     text?: string,
     *     html_text?: string,
     *     is_pinned?: bool,
     *     sticker_name?: 'green_checkmark'|'people_dancing'|'dancing_unicorn'|'heart'|'party_popper'|'people_waving_flags'|'splashing_narwhal'|'trophy'|'yeti_riding_unicorn'|'celebrating_people'|'determined_climbers'|'phoenix_spreading_love',
     * }  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/createstoryforrecord
     */
    public function createForRecord(string $recordGid, array $data, array $fields = []): Story
    {
        return $this->client->object(Story::class, 'POST', $this->path('/records/?/stories', $recordGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  array{
     *     limit?: int,
     *     created_after?: \DateTimeInterface|string,
     *     resource_subtype?: 'comment_added',
     *     sort_ascending?: bool,
     * }  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, Story>
     *
     * @see https://developers.asana.com/reference/getstoriesforgoal
     */
    public function getForGoal(string $goalGid, array $query = [], array $fields = []): LazyCollection
    {
        return $this->client->paginate(Story::class, $this->path('/goals/?/stories', $goalGid), $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{
     *     text?: string,
     *     html_text?: string,
     *     is_pinned?: bool,
     *     sticker_name?: 'green_checkmark'|'people_dancing'|'dancing_unicorn'|'heart'|'party_popper'|'people_waving_flags'|'splashing_narwhal'|'trophy'|'yeti_riding_unicorn'|'celebrating_people'|'determined_climbers'|'phoenix_spreading_love',
     * }  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/createstoryforgoal
     */
    public function createForGoal(string $goalGid, array $data, array $fields = []): Story
    {
        return $this->client->object(Story::class, 'POST', $this->path('/goals/?/stories', $goalGid), $this->options, data: $data, fields: $fields);
    }
}
