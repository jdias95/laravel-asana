<?php

use Illuminate\Support\Collection;

$samples = json_decode(file_get_contents(__DIR__.'/Fixtures/samples.json'), true);

it('fills every property of every data class', function (string $class, array $sample) {
    $data = new ("JDias95\\LaravelAsana\\Data\\{$class}")($sample);

    foreach ($sample as $property => $value) {
        $filled = $data->{$property} instanceof Collection ? $data->{$property}->isNotEmpty() : ! in_array($data->{$property}, [null, []], true);
        expect($filled)->toBeTrue("{$class}::\${$property} is empty");
    }
    expect(get_object_vars($data))->toHaveCount(count($sample));
})->with(array_map(fn (string $class) => [$class, $samples[$class]], array_combine(array_keys($samples), array_keys($samples))));

it('accepts a record with nothing but its ID', function (string $class) {
    expect((new ("JDias95\\LaravelAsana\\Data\\{$class}")(['gid' => '1']))->toArray())->toBe(['gid' => '1']);
})->with(array_keys($samples));
