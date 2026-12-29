<?php

namespace JDias95\LaravelAsana\Http;

use DateTimeInterface;
use Illuminate\Container\Attributes\Config;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\LazyCollection;
use JDias95\LaravelAsana\AsanaData;
use JDias95\LaravelAsana\Exceptions\AsanaException;
use JDias95\LaravelAsana\Exceptions\AuthenticationException;
use JDias95\LaravelAsana\Exceptions\ConnectionFailedException;
use SensitiveParameter;
use stdClass;
use Throwable;

final readonly class Client
{
    private const string BASE_URL = 'https://app.asana.com/api/1.0';

    public function __construct(#[Config('asana.token')] #[SensitiveParameter] private ?string $token) {}

    public function withToken(#[SensitiveParameter] string $token): self
    {
        return new self($token);
    }

    /**
     * @param  array<string, mixed>  $query
     * @param  array<string, mixed>|null  $data
     * @param  list<string>  $fields
     * @return array<string, mixed>
     */
    public function send(string $method, string $uri, RequestOptions $options, array $query = [], ?array $data = null, array $fields = []): array
    {
        $payload = ['query' => $this->query($query, $fields)];

        if ($data !== null) {
            $payload['json'] = ['data' => $data === [] ? new stdClass : $this->normalize($data)];
        }

        return $this->decode(fn (): Response => $this->request($method, $options)->send($method, $uri, $payload));
    }

    /**
     * Sends a form with files. Laravel sends streams whole again on a retry.
     *
     * @param  list<array{name: string, contents: resource|string, filename?: string}>  $parts
     * @param  list<string>  $fields
     * @return array<string, mixed>
     */
    public function multipart(string $uri, RequestOptions $options, array $parts, array $fields = []): array
    {
        return $this->decode(fn (): Response => $this->request('POST', $options)
            ->withQueryParameters($this->query([], $fields))
            ->asMultipart()
            ->post($uri, $parts));
    }

    /**
     * @template T of AsanaData
     *
     * @param  class-string<T>  $class
     * @param  array<string, mixed>  $query
     * @param  array<string, mixed>|null  $data
     * @param  list<string>  $fields
     * @return T
     */
    public function object(string $class, string $method, string $uri, RequestOptions $options, array $query = [], ?array $data = null, array $fields = []): AsanaData
    {
        return new $class(Arr::wrap(Arr::get($this->send($method, $uri, $options, $query, $data, $fields), 'data')));
    }

    /**
     * @template T of AsanaData
     *
     * @param  class-string<T>  $class
     * @param  array<string, mixed>  $query
     * @param  array<string, mixed>|null  $data
     * @param  list<string>  $fields
     * @return Collection<int, T>
     */
    public function collection(string $class, string $method, string $uri, RequestOptions $options, array $query = [], ?array $data = null, array $fields = []): Collection
    {
        return $class::collect(Arr::get($this->send($method, $uri, $options, $query, $data, $fields), 'data'));
    }

    /**
     * Nothing is sent until the list is read, and each page is fetched only when it is reached.
     *
     * @template T of AsanaData
     *
     * @param  class-string<T>  $class
     * @param  array<string, mixed>  $query
     * @param  list<string>  $fields
     * @return LazyCollection<int, T>
     */
    public function paginate(string $class, string $uri, RequestOptions $options, array $query = [], array $fields = []): LazyCollection
    {
        return LazyCollection::make(function () use ($class, $uri, $options, $query, $fields) {
            $query += ['limit' => 100];

            do {
                $body = $this->send('GET', $uri, $options, $query, fields: $fields);

                foreach ($class::collect(Arr::get($body, 'data')) as $item) {
                    yield $item;
                }

                $query['offset'] = Arr::get($body, 'next_page.offset');
            } while ($query['offset'] !== null);
        });
    }

    private function request(string $method, RequestOptions $options): PendingRequest
    {
        if ($this->token === null || $this->token === '') {
            throw new AuthenticationException('No Asana token is configured. Set ASANA_TOKEN or call Asana::withToken().');
        }

        return Http::baseUrl(self::BASE_URL)
            ->withToken($this->token)
            ->acceptJson()
            ->timeout($options->timeout)
            ->retry(
                $options->attempts,
                fn (int $attempt, Throwable $exception): int => $this->delay($attempt, $exception),
                fn (Throwable $exception): bool => $this->shouldRetry($method, $exception, $options),
                throw: false,
            );
    }

    /**
     * @param  callable(): Response  $send
     * @return array<string, mixed>
     */
    private function decode(callable $send): array
    {
        try {
            $response = $send();
        } catch (ConnectionException $exception) {
            throw new ConnectionFailedException('Could not reach Asana.', previous: $exception);
        }

        if ($response->failed()) {
            throw AsanaException::fromResponse($response);
        }

        $body = $response->json();

        if (! is_array($body) && $response->body() !== '') {
            throw new AsanaException("Asana's reply was not JSON.", $response);
        }

        return Arr::wrap($body);
    }

    /**
     * A 429 is always safe to repeat, because Asana refused the request. After any other
     * failure a POST may already have been carried out, so it is never sent twice.
     */
    private function shouldRetry(string $method, Throwable $exception, RequestOptions $options): bool
    {
        if ($exception instanceof RequestException && $exception->response->tooManyRequests()) {
            return $this->retryAfter($exception) <= $options->maxRetryAfter;
        }

        return $method !== 'POST'
            && ($exception instanceof ConnectionException || ($exception instanceof RequestException && $exception->response->serverError()));
    }

    /** Milliseconds to wait before the next attempt. */
    private function delay(int $attempt, Throwable $exception): int
    {
        $retryAfter = $exception instanceof RequestException ? $this->retryAfter($exception) : 0;

        return $retryAfter > 0 ? $retryAfter * 1000 : $attempt * 500;
    }

    private function retryAfter(RequestException $exception): int
    {
        return (int) $exception->response->header('Retry-After');
    }

    /**
     * @param  array<string, mixed>  $query
     * @param  list<string>  $fields
     * @return array<string, mixed>
     */
    private function query(array $query, array $fields): array
    {
        return Collection::make($query)
            ->when($fields !== [], fn (Collection $query) => $query->put('opt_fields', $fields))
            ->whereNotNull()
            ->map(fn (mixed $value): mixed => match (true) {
                is_bool($value) => $value ? 'true' : 'false',
                is_array($value) => Arr::join($value, ','),
                default => $this->normalize($value),
            })
            ->all();
    }

    /** Dates become ISO 8601, at any depth. */
    private function normalize(mixed $value): mixed
    {
        return match (true) {
            $value instanceof DateTimeInterface => $value->format(DateTimeInterface::ATOM),
            is_array($value) => Collection::make($value)->map(fn (mixed $item): mixed => $this->normalize($item))->all(),
            default => $value,
        };
    }
}
