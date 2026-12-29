<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use JDias95\LaravelAsana\AsanaData;

final readonly class StatusUpdate extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?User $author;

    public ?CarbonImmutable $created_at;

    public ?User $created_by;

    public ?bool $hearted;

    /** @var Collection<int, Like> */
    public Collection $hearts;

    public ?string $html_text;

    public ?bool $liked;

    /** @var Collection<int, Like> */
    public Collection $likes;

    public ?CarbonImmutable $modified_at;

    public ?int $num_hearts;

    public ?int $num_likes;

    public ?Project $parent;

    /** @var Collection<int, ReactionSummaryItem> */
    public Collection $reaction_summary;

    public ?string $resource_subtype;

    public ?string $status_type;

    public ?string $text;

    public ?string $title;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->author = $this->object('author', User::class);
        $this->created_at = $this->dateTime('created_at');
        $this->created_by = $this->object('created_by', User::class);
        $this->hearted = $this->boolean('hearted');
        $this->hearts = $this->objects('hearts', Like::class);
        $this->html_text = $this->string('html_text');
        $this->liked = $this->boolean('liked');
        $this->likes = $this->objects('likes', Like::class);
        $this->modified_at = $this->dateTime('modified_at');
        $this->num_hearts = $this->integer('num_hearts');
        $this->num_likes = $this->integer('num_likes');
        $this->parent = $this->object('parent', Project::class);
        $this->reaction_summary = $this->objects('reaction_summary', ReactionSummaryItem::class);
        $this->resource_subtype = $this->string('resource_subtype');
        $this->status_type = $this->string('status_type');
        $this->text = $this->string('text');
        $this->title = $this->string('title');
    }
}
