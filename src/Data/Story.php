<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use JDias95\LaravelAsana\AsanaData;

final readonly class Story extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?string $anchor_gid;

    public ?User $assignee;

    public ?string $comment_gid;

    public ?CarbonImmutable $created_at;

    public ?User $created_by;

    public ?CustomField $custom_field;

    public ?Task $dependency;

    public ?Task $duplicate_of;

    public ?Task $duplicated_from;

    public ?User $follower;

    public ?bool $hearted;

    /** @var Collection<int, Like> */
    public Collection $hearts;

    public ?string $html_text;

    public ?bool $is_editable;

    public ?bool $is_edited;

    public ?bool $is_pinned;

    public ?bool $liked;

    /** @var Collection<int, Like> */
    public Collection $likes;

    public ?string $new_approval_status;

    public ?StoryResponseDates $new_date_value;

    public ?StoryResponseDates $new_dates;

    public ?EnumOption $new_enum_value;

    /** @var Collection<int, EnumOption> */
    public Collection $new_multi_enum_values;

    public ?string $new_name;

    public ?int $new_number_value;

    /** @var Collection<int, User> */
    public Collection $new_people_value;

    public ?string $new_resource_subtype;

    public ?Section $new_section;

    public ?string $new_text_value;

    public ?int $num_hearts;

    public ?int $num_likes;

    public ?string $old_approval_status;

    public ?StoryResponseDates $old_date_value;

    public ?StoryResponseDates $old_dates;

    public ?EnumOption $old_enum_value;

    /** @var Collection<int, EnumOption> */
    public Collection $old_multi_enum_values;

    public ?string $old_name;

    public ?int $old_number_value;

    /** @var Collection<int, User> */
    public Collection $old_people_value;

    public ?string $old_resource_subtype;

    public ?Section $old_section;

    public ?string $old_text_value;

    /** @var Collection<int, Preview> */
    public Collection $previews;

    public ?Project $project;

    /** @var Collection<int, ReactionSummaryItem> */
    public Collection $reaction_summary;

    public ?string $resource_subtype;

    public ?string $source;

    public ?string $sticker_name;

    public ?Story $story;

    public ?Tag $tag;

    public ?Task $target;

    public ?Task $task;

    public ?string $text;

    public ?string $type;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->anchor_gid = $this->string('anchor_gid');
        $this->assignee = $this->object('assignee', User::class);
        $this->comment_gid = $this->string('comment_gid');
        $this->created_at = $this->dateTime('created_at');
        $this->created_by = $this->object('created_by', User::class);
        $this->custom_field = $this->object('custom_field', CustomField::class);
        $this->dependency = $this->object('dependency', Task::class);
        $this->duplicate_of = $this->object('duplicate_of', Task::class);
        $this->duplicated_from = $this->object('duplicated_from', Task::class);
        $this->follower = $this->object('follower', User::class);
        $this->hearted = $this->boolean('hearted');
        $this->hearts = $this->objects('hearts', Like::class);
        $this->html_text = $this->string('html_text');
        $this->is_editable = $this->boolean('is_editable');
        $this->is_edited = $this->boolean('is_edited');
        $this->is_pinned = $this->boolean('is_pinned');
        $this->liked = $this->boolean('liked');
        $this->likes = $this->objects('likes', Like::class);
        $this->new_approval_status = $this->string('new_approval_status');
        $this->new_date_value = $this->object('new_date_value', StoryResponseDates::class);
        $this->new_dates = $this->object('new_dates', StoryResponseDates::class);
        $this->new_enum_value = $this->object('new_enum_value', EnumOption::class);
        $this->new_multi_enum_values = $this->objects('new_multi_enum_values', EnumOption::class);
        $this->new_name = $this->string('new_name');
        $this->new_number_value = $this->integer('new_number_value');
        $this->new_people_value = $this->objects('new_people_value', User::class);
        $this->new_resource_subtype = $this->string('new_resource_subtype');
        $this->new_section = $this->object('new_section', Section::class);
        $this->new_text_value = $this->string('new_text_value');
        $this->num_hearts = $this->integer('num_hearts');
        $this->num_likes = $this->integer('num_likes');
        $this->old_approval_status = $this->string('old_approval_status');
        $this->old_date_value = $this->object('old_date_value', StoryResponseDates::class);
        $this->old_dates = $this->object('old_dates', StoryResponseDates::class);
        $this->old_enum_value = $this->object('old_enum_value', EnumOption::class);
        $this->old_multi_enum_values = $this->objects('old_multi_enum_values', EnumOption::class);
        $this->old_name = $this->string('old_name');
        $this->old_number_value = $this->integer('old_number_value');
        $this->old_people_value = $this->objects('old_people_value', User::class);
        $this->old_resource_subtype = $this->string('old_resource_subtype');
        $this->old_section = $this->object('old_section', Section::class);
        $this->old_text_value = $this->string('old_text_value');
        $this->previews = $this->objects('previews', Preview::class);
        $this->project = $this->object('project', Project::class);
        $this->reaction_summary = $this->objects('reaction_summary', ReactionSummaryItem::class);
        $this->resource_subtype = $this->string('resource_subtype');
        $this->source = $this->string('source');
        $this->sticker_name = $this->string('sticker_name');
        $this->story = $this->object('story', Story::class);
        $this->tag = $this->object('tag', Tag::class);
        $this->target = $this->object('target', Task::class);
        $this->task = $this->object('task', Task::class);
        $this->text = $this->string('text');
        $this->type = $this->string('type');
    }
}
