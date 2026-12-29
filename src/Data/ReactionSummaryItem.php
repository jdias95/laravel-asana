<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use JDias95\LaravelAsana\AsanaData;

final readonly class ReactionSummaryItem extends AsanaData
{
    public int|float|null $count;

    public ?string $emoji_base;

    public ?bool $reacted;

    public ?string $variant;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->count = $this->number('count');
        $this->emoji_base = $this->string('emoji_base');
        $this->reacted = $this->boolean('reacted');
        $this->variant = $this->string('variant');
    }
}
