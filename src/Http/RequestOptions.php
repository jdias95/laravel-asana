<?php

namespace Asana\Http;

use Illuminate\Container\Attributes\Config;

final readonly class RequestOptions
{
    /** @param  array<string, string>  $headers */
    public function __construct(
        #[Config('asana.timeout')] public int $timeout,
        #[Config('asana.attempts')] public int $attempts,
        #[Config('asana.max_retry_after')] public int $maxRetryAfter,
        #[Config('asana.headers')] public array $headers,
    ) {}

    public function with(?int $timeout = null, ?int $attempts = null): self
    {
        return new self($timeout ?? $this->timeout, $attempts ?? $this->attempts, $this->maxRetryAfter, $this->headers);
    }
}
