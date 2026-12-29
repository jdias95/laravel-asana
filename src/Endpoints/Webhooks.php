<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Endpoints;

use Illuminate\Support\LazyCollection;
use JDias95\LaravelAsana\Data\Webhook;
use JDias95\LaravelAsana\Endpoint;
use JDias95\LaravelAsana\Webhooks\SubscribesToWebhooks;

final class Webhooks extends Endpoint
{
    use SubscribesToWebhooks;

    /**
     * @param  array{limit?: int, workspace: string, resource?: string}  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, Webhook>
     *
     * @see https://developers.asana.com/reference/getwebhooks
     */
    public function getAll(array $query, array $fields = []): LazyCollection
    {
        return $this->client->paginate(Webhook::class, '/webhooks', $this->options, query: $query, fields: $fields);
    }

    /**
     * @param  array{resource: string, target: string, filters?: list<array{
     *     resource_type?: string,
     *     resource_subtype?: string,
     *     action?: string,
     *     fields?: list<string>,
     * }>}  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/createwebhook
     */
    public function create(array $data, array $fields = []): Webhook
    {
        return $this->client->object(Webhook::class, 'POST', '/webhooks', $this->options, data: $data, fields: $fields);
    }

    /**
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/getwebhook
     */
    public function get(string $webhookGid, array $fields = []): Webhook
    {
        return $this->client->object(Webhook::class, 'GET', $this->path('/webhooks/?', $webhookGid), $this->options, fields: $fields);
    }

    /**
     * @param  array{filters?: list<array{
     *     resource_type?: string,
     *     resource_subtype?: string,
     *     action?: string,
     *     fields?: list<string>,
     * }>}  $data
     * @param  list<string>  $fields
     *
     * @see https://developers.asana.com/reference/updatewebhook
     */
    public function update(string $webhookGid, array $data, array $fields = []): Webhook
    {
        return $this->client->object(Webhook::class, 'PUT', $this->path('/webhooks/?', $webhookGid), $this->options, data: $data, fields: $fields);
    }

    /**
     * @see https://developers.asana.com/reference/deletewebhook
     */
    public function delete(string $webhookGid): void
    {
        $this->client->send('DELETE', $this->path('/webhooks/?', $webhookGid), $this->options);
    }
}
