<?php

namespace JDias95\LaravelAsana\Webhooks;

use Illuminate\Queue\SerializesModels;
use JDias95\LaravelAsana\Data\Event;

/** Asana reported a change. Queue your listeners, because Asana expects an answer within 10 seconds. */
class AsanaEventReceived
{
    use SerializesModels;

    public function __construct(public Event $event, public AsanaWebhook $webhook) {}
}
