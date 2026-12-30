<?php

namespace JDias95\LaravelAsana;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use JDias95\LaravelAsana\Exceptions\AsanaException;
use JDias95\LaravelAsana\Http\Client;
use JDias95\LaravelAsana\Http\RequestOptions;

abstract class Endpoint
{
    final public function __construct(protected readonly Client $client, protected readonly RequestOptions $options) {}

    /** Seconds to wait for each reply. */
    public function timeout(int $seconds): static
    {
        return new static($this->client, $this->options->with(timeout: $seconds));
    }

    /** How many times to try, including the first. */
    public function retry(int $attempts): static
    {
        return new static($this->client, $this->options->with(attempts: $attempts));
    }

    /** Replaces each "?" with an encoded ID, so an ID can never lead to a different address. */
    protected function path(string $template, string ...$ids): string
    {
        $encoded = Collection::make($ids)->map(function (string $id) use ($template): string {
            // A dot segment would be removed from the address, which then belongs to another endpoint.
            if (Collection::make(['', '.', '..'])->containsStrict(Str::trim($id))) {
                throw new AsanaException("An ID for [{$template}] is blank or only dots.");
            }

            return rawurlencode($id);
        });

        return Str::replaceArray('?', $encoded->all(), $template);
    }
}
