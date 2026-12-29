<?php

namespace JDias95\LaravelAsana\Generator;

/** How one property of a data class is declared, converted and tested. */
final readonly class DataProperty
{
    public function __construct(
        /** The PHP type. */
        public string $type,

        /** The AsanaData method that converts the value. */
        public string $converter,

        /** A value that the converter accepts, for the tests. */
        public mixed $sample,

        /** The data class to convert to. */
        public ?string $class = null,

        /** The PHPStan type, when the PHP type does not say enough. */
        public ?string $doc = null,
    ) {}

    public function declaration(string $name): string
    {
        $doc = $this->doc === null ? '' : "    /** @var {$this->doc} */\n";

        return "{$doc}    public {$this->type} \${$name};\n";
    }

    public function assignment(string $name): string
    {
        $class = $this->class === null ? '' : ", {$this->class}::class";

        return "        \$this->{$name} = \$this->{$this->converter}('{$name}'{$class});";
    }
}
