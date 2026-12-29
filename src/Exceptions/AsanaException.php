<?php

namespace JDias95\LaravelAsana\Exceptions;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use RuntimeException;
use Throwable;

class AsanaException extends RuntimeException
{
    final public function __construct(string $message, public readonly ?Response $response = null, ?Throwable $previous = null)
    {
        parent::__construct($message, $response?->status() ?? 0, $previous);
    }

    public static function fromResponse(Response $response): self
    {
        $class = match ($response->status()) {
            400 => ValidationException::class,
            401 => AuthenticationException::class,
            402 => PaymentRequiredException::class,
            403 => ForbiddenException::class,
            404 => NotFoundException::class,
            429 => RateLimitException::class,
            default => self::class,
        };

        $message = $response->json('errors.0.message');

        return new $class(is_string($message) ? $message : "Asana responded with status {$response->status()}.", $response);
    }

    /**
     * Every message Asana sent.
     *
     * @return Collection<int, string>
     */
    public function errors(): Collection
    {
        return Collection::make(Arr::wrap($this->response?->json('errors.*.message')))
            ->filter(fn (mixed $message): bool => is_string($message))
            ->values();
    }
}
