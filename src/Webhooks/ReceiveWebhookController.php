<?php

namespace JDias95\LaravelAsana\Webhooks;

use Illuminate\Http\Request;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Response;
use JDias95\LaravelAsana\Data\Event as AsanaEvent;

final class ReceiveWebhookController
{
    public function __invoke(Request $request, AsanaWebhook $asanaWebhook): HttpResponse
    {
        $secret = $request->header('X-Hook-Secret');

        return $secret === null || $secret === '' ? $this->receive($request, $asanaWebhook) : $this->shakeHands($secret, $asanaWebhook);
    }

    /** Asana sends the secret once, while it creates the webhook, and expects it back. */
    private function shakeHands(string $secret, AsanaWebhook $webhook): HttpResponse
    {
        return $webhook->claim($secret)
            ? Response::make()->header('X-Hook-Secret', $secret)
            : Response::make(status: 403);
    }

    private function receive(Request $request, AsanaWebhook $webhook): HttpResponse
    {
        $signature = hash_hmac('sha256', $request->getContent(), (string) $webhook->secret);

        if ($webhook->secret === null || ! hash_equals($signature, (string) $request->header('X-Hook-Signature'))) {
            return Response::make(status: 401);
        }

        AsanaEvent::collect($request->json('events'))
            ->each(fn (AsanaEvent $event) => Event::dispatch(new AsanaEventReceived($event, $webhook)));

        return Response::make();
    }
}
