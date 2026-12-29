<?php

namespace JDias95\LaravelAsana\Generator;

/** One written endpoint method, and what the tests need to know to call it. */
final readonly class EndpointMethod
{
    /**
     * @param  array<int, string>  $imports
     * @param  array<int, mixed>  $arguments
     */
    public function __construct(
        public string $code,
        public array $imports,
        public array $arguments,
        public string $returns,
        public bool $list,
    ) {}
}
