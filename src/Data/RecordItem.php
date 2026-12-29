<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use JDias95\LaravelAsana\AsanaData;

final readonly class RecordItem extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?string $name;

    public ?int $comment_count;

    public ?CarbonImmutable $created_at;

    public ?User $created_by;

    /** @var Collection<int, CustomField> */
    public Collection $custom_fields;

    public ?string $default_access_level;

    public ?CarbonImmutable $deleted_at;

    public ?bool $is_in_archived_table;

    public ?CarbonImmutable $modified_at;

    public ?string $permalink_url;

    public ?Table $table;

    public ?Workspace $workspace;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->name = $this->string('name');
        $this->comment_count = $this->integer('comment_count');
        $this->created_at = $this->dateTime('created_at');
        $this->created_by = $this->object('created_by', User::class);
        $this->custom_fields = $this->objects('custom_fields', CustomField::class);
        $this->default_access_level = $this->string('default_access_level');
        $this->deleted_at = $this->dateTime('deleted_at');
        $this->is_in_archived_table = $this->boolean('is_in_archived_table');
        $this->modified_at = $this->dateTime('modified_at');
        $this->permalink_url = $this->string('permalink_url');
        $this->table = $this->object('table', Table::class);
        $this->workspace = $this->object('workspace', Workspace::class);
    }
}
