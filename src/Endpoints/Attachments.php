<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use Illuminate\Support\LazyCollection;
use JDias95\LaravelAsana\Concerns\UploadsAttachments;
use JDias95\LaravelAsana\Data\Attachment;
use JDias95\LaravelAsana\Endpoint;

final class Attachments extends Endpoint
{
    use UploadsAttachments;

    /**
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/getattachment
     */
    public function get(string $attachmentGid, array $fields = []): Attachment
    {
        return $this->client->object(Attachment::class, 'GET', $this->path('/attachments/?', $attachmentGid), $this->options, fields: $fields);
    }

    /**
     * @see https://developers.asana.com/reference/deleteattachment
     */
    public function delete(string $attachmentGid): void
    {
        $this->client->send('DELETE', $this->path('/attachments/?', $attachmentGid), $this->options);
    }

    /**
     * @param  array{limit?: int, parent: string}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, Attachment>
     *
     * @see https://developers.asana.com/reference/getattachmentsforobject
     */
    public function getForObject(array $query, array $fields = []): LazyCollection
    {
        return $this->client->paginate(Attachment::class, '/attachments', $this->options, query: $query, fields: $fields);
    }
}
