<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use Illuminate\Support\Collection;
use JDias95\LaravelAsana\AsanaData;

final readonly class TaskTemplateRecipe extends AsanaData
{
    public ?string $name;

    /** @var Collection<int, Attachment> */
    public Collection $attachments;

    /** @var Collection<int, CustomField> */
    public Collection $custom_fields;

    /** @var Collection<int, TaskTemplateRecipe> */
    public Collection $dependencies;

    /** @var Collection<int, TaskTemplateRecipe> */
    public Collection $dependents;

    public ?string $description;

    public ?string $due_time;

    /** @var Collection<int, User> */
    public Collection $followers;

    public ?string $html_description;

    /** @var Collection<int, Project> */
    public Collection $memberships;

    public ?int $relative_due_on;

    public ?int $relative_start_on;

    /** @var Collection<int, TaskTemplateRecipe> */
    public Collection $subtasks;

    public ?string $task_resource_subtype;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->name = $this->string('name');
        $this->attachments = $this->objects('attachments', Attachment::class);
        $this->custom_fields = $this->objects('custom_fields', CustomField::class);
        $this->dependencies = $this->objects('dependencies', TaskTemplateRecipe::class);
        $this->dependents = $this->objects('dependents', TaskTemplateRecipe::class);
        $this->description = $this->string('description');
        $this->due_time = $this->string('due_time');
        $this->followers = $this->objects('followers', User::class);
        $this->html_description = $this->string('html_description');
        $this->memberships = $this->objects('memberships', Project::class);
        $this->relative_due_on = $this->integer('relative_due_on');
        $this->relative_start_on = $this->integer('relative_start_on');
        $this->subtasks = $this->objects('subtasks', TaskTemplateRecipe::class);
        $this->task_resource_subtype = $this->string('task_resource_subtype');
    }
}
