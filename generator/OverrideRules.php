<?php

namespace Asana\Generator;

use Illuminate\Support\Facades\File;

/** The decisions in overrides.php, which explains each one. */
final readonly class OverrideRules
{
    /**
     * @param  list<string>  $excludedTags
     * @param  list<string>  $handwritten
     * @param  array<string, array{string, string}>  $endpoints
     * @param  array<string, string>  $methods
     * @param  array<string, string>  $schemas
     * @param  array<string, string>  $paging
     * @param  list<string>  $customFieldFilters
     * @param  list<string>  $emptyReplies
     * @param  list<string>  $optionalGid
     * @param  list<string>  $dateTimes
     * @param  array<string, class-string>  $traits
     * @param  list<string>  $classes
     * @param  list<string>  $acceptedRenames
     */
    public function __construct(
        public array $excludedTags = [],
        public array $handwritten = [],
        public array $endpoints = [],
        public array $methods = [],
        public array $schemas = [],
        public array $paging = [],
        public array $customFieldFilters = [],
        public array $emptyReplies = [],
        public array $optionalGid = [],
        public array $dateTimes = [],
        public array $traits = [],
        public array $classes = [],
        public array $acceptedRenames = [],
    ) {}

    public static function load(string $path): self
    {
        return new self(...File::getRequire($path));
    }
}
