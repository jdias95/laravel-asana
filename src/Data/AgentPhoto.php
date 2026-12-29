<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use JDias95\LaravelAsana\AsanaData;

final readonly class AgentPhoto extends AsanaData
{
    public ?string $image_1024x1024;

    public ?string $image_128x128;

    public ?string $image_21x21;

    public ?string $image_27x27;

    public ?string $image_36x36;

    public ?string $image_60x60;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->image_1024x1024 = $this->string('image_1024x1024');
        $this->image_128x128 = $this->string('image_128x128');
        $this->image_21x21 = $this->string('image_21x21');
        $this->image_27x27 = $this->string('image_27x27');
        $this->image_36x36 = $this->string('image_36x36');
        $this->image_60x60 = $this->string('image_60x60');
    }
}
