<?php

namespace JDias95\LaravelAsana\Tests\Fixtures;

use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;
use JDias95\LaravelAsana\Endpoint;

/** A hand-written stand-in for a generated endpoint. */
final class Widgets extends Endpoint
{
    public function get(string $widgetGid): Widget
    {
        return $this->client->object(Widget::class, 'GET', $this->path('/widgets/?', $widgetGid), $this->options);
    }

    /**
     * @param  array<string, mixed>  $query
     * @return LazyCollection<int, Widget>
     */
    public function getAll(array $query = []): LazyCollection
    {
        return $this->client->paginate(Widget::class, '/widgets', $this->options, query: $query);
    }

    /** @return Collection<int, Widget> */
    public function getForGadget(string $gadgetGid): Collection
    {
        return $this->client->collection(Widget::class, 'GET', $this->path('/gadgets/?/widgets', $gadgetGid), $this->options);
    }
}
