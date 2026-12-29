<?php

use Carbon\CarbonImmutable;
use JDias95\LaravelAsana\Exceptions\AsanaException;
use JDias95\LaravelAsana\Tests\Fixtures\Widget;

it('converts each kind of value', function () {
    $widget = new Widget(['gid' => 12, 'size' => '7', 'score' => 1.5, 'active' => false, 'created_at' => '2026-01-02T03:04:05.000Z',
        'parent' => ['gid' => '2'], 'children' => [['gid' => '3'], 'junk'], 'tags' => ['a', 5, 'b'], 'extra' => ['x' => 1]]);

    expect($widget)->gid->toBe('12')->size->toBe(7)->score->toBe(1.5)->active->toBeFalse()->extra->toBe(['x' => 1])
        ->and($widget->created_at)->toBeInstanceOf(CarbonImmutable::class)
        ->and($widget->parent?->gid)->toBe('2')
        ->and($widget->children->pluck('gid')->all())->toBe(['3'])
        ->and($widget->tags->all())->toBe(['a', 'b']);
});

it('tells "not requested" from "empty"', function () {
    $widget = new Widget(['gid' => '1', 'name' => null, 'parent' => ['gid' => '2']]);
    expect($widget)->name->toBeNull()->children->toBeEmpty()
        ->and($widget->has('name'))->toBeTrue()->and($widget->has('children'))->toBeFalse()->and($widget->has('parent.gid'))->toBeTrue()
        ->and($widget->raw('parent.gid'))->toBe('2')
        ->and($widget->toArray())->toBe(['gid' => '1', 'name' => null, 'parent' => ['gid' => '2']])
        ->and(json_encode($widget))->toBe('{"gid":"1","name":null,"parent":{"gid":"2"}}');
});

it('rejects a record without a gid', fn () => new Widget(['name' => 'x']))->throws(AsanaException::class, '[gid]');

it('reads values of an unexpected type as null', function () {
    $widget = new Widget(['gid' => '1', 'name' => ['x'], 'size' => 'big', 'score' => 'high', 'active' => 'yes', 'created_at' => '', 'parent' => 'x']);

    expect($widget)->name->toBeNull()->size->toBeNull()->score->toBeNull()->active->toBeNull()->created_at->toBeNull()->parent->toBeNull();
});
