<?php

namespace Asana\Webhooks;

use Asana\Data\Event;
use Illuminate\Queue\SerializesModels;

/** Asana reported a change. Queue your listeners, because Asana expects an answer within 10 seconds. */
class AsanaEventReceived
{
    use SerializesModels;

    public function __construct(public Event $event, public AsanaWebhook $webhook) {}
}
