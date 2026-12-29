<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use JDias95\LaravelAsana\AsanaData;

final readonly class TaskDependency extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?string $name;

    public int|float|null $actual_time_minutes;

    public ?string $approval_status;

    public ?User $assigned_by;

    public ?User $assignee;

    public ?Section $assignee_section;

    public ?string $assignee_status;

    public ?bool $completed;

    public ?CarbonImmutable $completed_at;

    public ?User $completed_by;

    public ?CarbonImmutable $created_at;

    public ?TaskDependencyCreatedBy $created_by;

    /** @var Collection<int, CustomField> */
    public Collection $custom_fields;

    public ?CustomType $custom_type;

    public ?CustomTypeStatusOption $custom_type_status_option;

    /** @var Collection<int, Reference> */
    public Collection $dependencies;

    public ?string $dependency_type;

    /** @var Collection<int, Reference> */
    public Collection $dependents;

    public ?CarbonImmutable $due_at;

    public ?string $due_on;

    /** @var Collection<int, EffectiveTaskMembership> */
    public Collection $effective_memberships;

    public ?TaskDependencyExternal $external;

    /** @var Collection<int, User> */
    public Collection $followers;

    public ?bool $has_subtasks_date_mismatch;

    public ?bool $hearted;

    /** @var Collection<int, Like> */
    public Collection $hearts;

    public ?string $html_notes;

    public ?bool $is_rendered_as_separator;

    public ?bool $liked;

    /** @var Collection<int, Like> */
    public Collection $likes;

    /** @var Collection<int, TaskMembership> */
    public Collection $memberships;

    public ?CarbonImmutable $modified_at;

    public ?string $notes;

    public ?int $num_hearts;

    public ?int $num_likes;

    public ?int $num_subtasks;

    public ?Task $parent;

    public ?string $permalink_url;

    /** @var Collection<int, Project> */
    public Collection $projects;

    public ?string $resource_subtype;

    public ?CarbonImmutable $start_at;

    public ?string $start_on;

    /** @var Collection<int, Tag> */
    public Collection $tags;

    public ?Workspace $workspace;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->name = $this->string('name');
        $this->actual_time_minutes = $this->number('actual_time_minutes');
        $this->approval_status = $this->string('approval_status');
        $this->assigned_by = $this->object('assigned_by', User::class);
        $this->assignee = $this->object('assignee', User::class);
        $this->assignee_section = $this->object('assignee_section', Section::class);
        $this->assignee_status = $this->string('assignee_status');
        $this->completed = $this->boolean('completed');
        $this->completed_at = $this->dateTime('completed_at');
        $this->completed_by = $this->object('completed_by', User::class);
        $this->created_at = $this->dateTime('created_at');
        $this->created_by = $this->object('created_by', TaskDependencyCreatedBy::class);
        $this->custom_fields = $this->objects('custom_fields', CustomField::class);
        $this->custom_type = $this->object('custom_type', CustomType::class);
        $this->custom_type_status_option = $this->object('custom_type_status_option', CustomTypeStatusOption::class);
        $this->dependencies = $this->objects('dependencies', Reference::class);
        $this->dependency_type = $this->string('dependency_type');
        $this->dependents = $this->objects('dependents', Reference::class);
        $this->due_at = $this->dateTime('due_at');
        $this->due_on = $this->string('due_on');
        $this->effective_memberships = $this->objects('effective_memberships', EffectiveTaskMembership::class);
        $this->external = $this->object('external', TaskDependencyExternal::class);
        $this->followers = $this->objects('followers', User::class);
        $this->has_subtasks_date_mismatch = $this->boolean('has_subtasks_date_mismatch');
        $this->hearted = $this->boolean('hearted');
        $this->hearts = $this->objects('hearts', Like::class);
        $this->html_notes = $this->string('html_notes');
        $this->is_rendered_as_separator = $this->boolean('is_rendered_as_separator');
        $this->liked = $this->boolean('liked');
        $this->likes = $this->objects('likes', Like::class);
        $this->memberships = $this->objects('memberships', TaskMembership::class);
        $this->modified_at = $this->dateTime('modified_at');
        $this->notes = $this->string('notes');
        $this->num_hearts = $this->integer('num_hearts');
        $this->num_likes = $this->integer('num_likes');
        $this->num_subtasks = $this->integer('num_subtasks');
        $this->parent = $this->object('parent', Task::class);
        $this->permalink_url = $this->string('permalink_url');
        $this->projects = $this->objects('projects', Project::class);
        $this->resource_subtype = $this->string('resource_subtype');
        $this->start_at = $this->dateTime('start_at');
        $this->start_on = $this->string('start_on');
        $this->tags = $this->objects('tags', Tag::class);
        $this->workspace = $this->object('workspace', Workspace::class);
    }
}
