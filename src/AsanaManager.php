<?php

namespace JDias95\LaravelAsana;

use Illuminate\Container\Attributes\Singleton;
use JDias95\LaravelAsana\Http\Client;
use JDias95\LaravelAsana\Http\RequestOptions;
use SensitiveParameter;

/** The entry point to the API, with one method per endpoint. The Asana facade is the short way to reach it. */
#[Singleton]
final readonly class AsanaManager
{
    use ProvidesEndpoints;

    public function __construct(private Client $client, private RequestOptions $options) {}

    /** Uses another account for the calls that follow, without changing the default. */
    public function withToken(#[SensitiveParameter] string $token): self
    {
        return new self($this->client->withToken($token), $this->options);
    }
}
