<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use JDias95\LaravelAsana\AsanaData;

final readonly class Preview extends AsanaData
{
    public ?string $fallback;

    public ?string $footer;

    public ?string $header;

    public ?string $header_link;

    public ?string $html_text;

    public ?string $text;

    public ?string $title;

    public ?string $title_link;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->fallback = $this->string('fallback');
        $this->footer = $this->string('footer');
        $this->header = $this->string('header');
        $this->header_link = $this->string('header_link');
        $this->html_text = $this->string('html_text');
        $this->text = $this->string('text');
        $this->title = $this->string('title');
        $this->title_link = $this->string('title_link');
    }
}
