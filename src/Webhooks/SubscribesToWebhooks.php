<?php

namespace JDias95\LaravelAsana\Webhooks;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use JDias95\LaravelAsana\Data\Webhook;
use JDias95\LaravelAsana\Endpoints\Webhooks;
use JDias95\LaravelAsana\Exceptions\NotFoundException;
use JDias95\LaravelAsana\Exceptions\ValidationException;
use JDias95\LaravelAsana\Exceptions\WebhookException;
use Throwable;

/** @mixin Webhooks */
trait SubscribesToWebhooks
{
    /**
     * Receives events about a resource in this app, as AsanaEventReceived.
     *
     * Asana calls the app back before this returns, so the app must be publicly reachable
     * and able to answer a second request while the first is open.
     *
     * @param  list<array{resource_type?: string, resource_subtype?: string, action?: string, fields?: list<string>}>  $filters
     */
    public function subscribe(string $resourceGid, array $filters = []): Webhook
    {
        if (! Route::has('asana.webhook')) {
            throw new WebhookException('Webhooks are off. Set asana.webhooks.path, then publish the "asana-migrations" tag and migrate.');
        }

        $pending = AsanaWebhook::query()->create(['token' => Str::random(40), 'resource_gid' => $resourceGid]);

        try {
            $webhook = $this->completeHandshake($pending, $filters);
        } catch (Throwable $exception) {
            $pending->delete();

            throw $exception instanceof ValidationException && $pending->getConnection()->transactionLevel() > 0
                ? $this->transactionProblem($exception)
                : $exception;
        }

        $pending->update(['webhook_gid' => $webhook->gid]);

        return $webhook;
    }

    /** Deletes the webhook at Asana, then forgets it here. */
    public function unsubscribe(string $webhookGid): void
    {
        $received = AsanaWebhook::query()->where('webhook_gid', $webhookGid);

        try {
            $this->delete($webhookGid);
        } catch (NotFoundException $exception) {
            // Asana itself deletes a webhook that keeps failing. If this app never had it either, the ID is wrong.
            if ($received->doesntExist()) {
                throw $exception;
            }
        }

        $received->delete();
    }

    /** @param  list<array<string, mixed>>  $filters */
    private function completeHandshake(AsanaWebhook $pending, array $filters): Webhook
    {
        $reply = $this->client->send('POST', '/webhooks', $this->options, data: [
            'resource' => $pending->resource_gid,
            'target' => $this->target($pending),
            ...$filters === [] ? [] : ['filters' => $filters],
        ]);

        // Asana repeats the secret in its reply, which proves that the handshake came from Asana.
        $secret = $pending->refresh()->secret;

        if ($secret === null || ! hash_equals($secret, (string) Arr::get($reply, 'X-Hook-Secret'))) {
            throw new WebhookException("The secret this app received does not match the one in Asana's reply.");
        }

        return new Webhook(Arr::wrap(Arr::get($reply, 'data')));
    }

    /** Asana refuses a webhook when the handshake fails, and inside a transaction it always does. */
    private function transactionProblem(ValidationException $exception): WebhookException
    {
        return new WebhookException(
            "Asana refused the webhook: {$exception->getMessage()} The likely cause is the open database transaction. Asana calls the app back while the webhook is created, and that request cannot see the new row yet. Call subscribe() outside the transaction.",
            $exception->response,
            $exception,
        );
    }

    /** The host comes from the config, never from the current request, which a visitor could forge. */
    private function target(AsanaWebhook $pending): string
    {
        $host = Config::get('asana.webhooks.url') ?: Config::string('app.url');

        return Str::rtrim($host, '/').URL::route('asana.webhook', $pending, absolute: false);
    }
}
