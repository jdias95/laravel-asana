<?php

namespace JDias95\LaravelAsana\Exceptions;

final class RateLimitException extends AsanaException
{
    /** Seconds to wait before trying again, or 0 if Asana did not say. */
    public function retryAfter(): int
    {
        return (int) $this->response?->header('Retry-After');
    }
}
