<?php

namespace JDias95\LaravelAsana\Tests\Fixtures;

use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use JDias95\LaravelAsana\AsanaData;

/** A hand-written stand-in for a generated data class, with one property per conversion. */
final readonly class Widget extends AsanaData
{
    public string $gid;

    public ?string $name;

    public ?int $size;

    public int|float|null $score;

    public ?bool $active;

    public ?CarbonImmutable $created_at;

    public ?Widget $parent;

    /** @var Collection<int, Widget> */
    public Collection $children;

    /** @var Collection<int, string> */
    public Collection $tags;

    /** @var array<array-key, mixed> */
    public array $extra;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->name = $this->string('name');
        $this->size = $this->integer('size');
        $this->score = $this->number('score');
        $this->active = $this->boolean('active');
        $this->created_at = $this->dateTime('created_at');
        $this->parent = $this->object('parent', Widget::class);
        $this->children = $this->objects('children', Widget::class);
        $this->tags = $this->strings('tags');
        $this->extra = $this->items('extra');
    }
}
