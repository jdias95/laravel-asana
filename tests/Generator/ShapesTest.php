<?php

use JDias95\LaravelAsana\Generator\Shapes;

it('describes request values as PHPStan types', function (array $schema, string $expected) {
    expect((new Shapes(spec()))->of($schema))->toBe($expected);
})->with([
    [['type' => 'string', 'nullable' => true], 'string|null'],
    [['type' => 'string', 'format' => 'date-time'], '\DateTimeInterface|string'],
    [['type' => 'string', 'format' => 'date'], 'string'],
    [['type' => 'array', 'items' => ['type' => 'integer']], 'list<int>'],
    [['type' => 'string', 'enum' => ['a', 'b']], "'a'|'b'"],
    [['oneOf' => [['type' => 'string'], ['type' => 'object', 'properties' => ['gid' => ['type' => 'string']]]]], 'string|array{gid?: string}'],
    [['type' => 'object', 'required' => ['a'], 'properties' => ['a' => ['type' => 'boolean'], 'b.c' => ['type' => 'number'], 'r' => ['type' => 'string', 'readOnly' => true]]], "array{a: bool, 'b.c'?: int|float}"],
    [['type' => 'object'], 'array<array-key, mixed>'],
]);

it('puts more than three keys on separate lines', function () {
    $schema = ['type' => 'object', 'properties' => array_fill_keys(['a', 'b', 'c', 'd'], ['type' => 'string'])];

    expect((new Shapes(spec()))->of(['type' => 'array', 'items' => $schema]))
        ->toBe("list<array{\n    a?: string,\n    b?: string,\n    c?: string,\n    d?: string,\n}>");
});

it('stops describing objects nested more than three deep', function () {
    $schema = ['type' => 'object', 'properties' => ['e' => ['type' => 'string']]];

    foreach (['d', 'c', 'b', 'a'] as $key) {
        $schema = ['type' => 'object', 'properties' => [$key => $schema]];
    }

    expect((new Shapes(spec()))->of($schema))->toBe('array{a?: array{b?: array{c?: array{d?: array<array-key, mixed>}}}}');
});

it('leaves out null from an enum and names an unknown type mixed', function () {
    expect((new Shapes(spec())))
        ->of(['type' => 'string', 'enum' => ['a', null], 'nullable' => true])->toBe("'a'|null")
        ->of(['nullable' => true])->toBe('mixed');
});

it('accepts any keys when every documented key is read-only', function () {
    $schema = ['type' => 'object', 'properties' => ['gid' => ['type' => 'string', 'readOnly' => true]]];

    expect((new Shapes(spec()))->of($schema))->toBe('array<array-key, mixed>');
});
