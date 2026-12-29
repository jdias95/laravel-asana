<?php

namespace JDias95\LaravelAsana\Generator;

/** One parameter of an endpoint method. */
final readonly class MethodParameter
{
    public function __construct(
        /** As it appears in the method's signature. */
        public string $declaration,

        /** The value that the tests pass. */
        public mixed $argument,

        /** Its PHPStan type. */
        public ?string $doc = null,

        /** How it is passed on to the client. */
        public ?string $call = null,
    ) {}
}
