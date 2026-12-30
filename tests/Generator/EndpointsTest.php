<?php

use Asana\Generator\DataClasses;
use Asana\Generator\Endpoints;
use Asana\Generator\Naming;
use Asana\Generator\Shapes;

/**
 * @param  array<string, mixed>  $spec
 * @param  array<string, array<array-key, mixed>>  $overrides
 * @param  list<string>  $known
 */
function endpoints(array $spec = [], array $overrides = [], array $known = []): Endpoints
{
    [$spec, $overrides] = [spec($spec), overrides($overrides)];
    $naming = new Naming($overrides);

    return new Endpoints($spec, $naming, new Shapes($spec), new DataClasses($spec, $naming, $overrides), $overrides, $known);
}

function endpoint(string $class, mixed ...$arguments): string
{
    return endpoints(...$arguments)->build()["src/Endpoints/{$class}.php"];
}

it('writes one documented method per operation', function () {
    expect(endpoint('Widgets'))
        ->toContain('final class Widgets extends Endpoint')
        ->toContain('public function getAll(array $query, array $fields = []): LazyCollection')
        ->toContain('return $this->client->paginate(Widget::class, \'/widgets\', $this->options, query: $query, fields: $fields);')
        ->toContain('public function get(string $widgetGid, array $fields = []): Widget')
        ->toContain('$this->path(\'/widgets/?\', $widgetGid)')
        ->toContain('public function create(array $data, array $fields = []): Widget')
        ->toContain('public function delete(string $widgetGid): void')
        ->toContain('public function getForGadget(string $gadgetGid): Collection')
        ->toContain('public function getHolder(string $holderGid): Holder')
        ->toContain('@see https://developers.asana.com/reference/getwidget');
});

it('describes the data and query of each method', function () {
    expect(endpoint('Widgets'))
        ->toContain('@param  array{limit?: int, workspace: string, modified_since?: \DateTimeInterface|string}  $query')
        ->toContain('@param  array{name: string, notes?: string|null, label?: string|array{gid?: string}}  $data')
        ->toContain('@param  list<string>  $fields')
        ->toContain('@return LazyCollection<int, Widget>')
        ->toContain('@return Collection<int, Widget>');
});

it('leaves out the parameters that the client handles', function () {
    expect(endpoint('Widgets'))->not->toContain('opt_pretty')->not->toContain('opt_fields')->not->toContain('offset');
});

it('skips command and deprecated operations', function () {
    expect(endpoints()->build()->keys()->all())->toBe(['src/Endpoints/Widgets.php'])
        ->and(endpoint('Widgets'))->not->toContain('getOld')->not->toContain('@deprecated');
});

it('keeps an operation that was deprecated after its release', function () {
    expect(endpoint('Widgets', known: ['getOldWidget']))->toContain("     * @deprecated by Asana.\n")->toContain('public function getOld(string $widgetGid): Widget');
});

it('adds hand-written methods, even to an endpoint with no others', function () {
    $files = endpoints(overrides: ['traits' => ['Widgets' => 'App\Paints', 'Extras' => 'App\Extra']])->build();

    expect($files['src/Endpoints/Widgets.php'])->toContain('use App\Paints;')->toContain("{\n    use Paints;\n\n    /**")
        ->and($files['src/Endpoints/Extras.php'])->toContain('final class Extras extends Endpoint')->toContain("{\n    use Extra;\n}");
});

it('refuses two methods with one name', function () {
    expect(fn () => endpoints(overrides: ['methods' => ['getHolder' => 'get']])->build())
        ->toThrow(RuntimeException::class, 'Widgets::get() would be written twice. Name getHolder under "methods" in overrides.php.');
});

it('refuses a file upload that nobody has written by hand', function () {
    expect(fn () => endpoints(overrides: ['handwritten' => []])->build())
        ->toThrow(RuntimeException::class, 'uploadFileForWidget takes multipart/form-data. Write it by hand and list it under "handwritten" in overrides.php.');
});

it('refuses a response it does not understand', function (array $data) {
    $path = 'paths./holders/{holder_gid}.get.responses.200.content.application/json.schema.properties.data';

    expect(fn () => endpoints([$path => $data])->build())->toThrow(RuntimeException::class, 'getHolder returns something the generator does not understand.');
})->with([
    'a plain value' => [['type' => 'string']],
    'a list of plain values' => [['type' => 'array', 'items' => ['type' => 'string']]],
    'a record with no name' => [['type' => 'object', 'properties' => ['gid' => ['type' => 'string']]]],
    'nothing at all' => [[]],
]);

it('returns nothing when Asana does', function () {
    $path = 'paths./holders/{holder_gid}.get.responses.200.content.application/json.schema.properties.data';

    expect(endpoint('Widgets', spec: [$path => ['type' => 'object']]))->toContain('public function getHolder(string $holderGid): void');
});

it('returns nothing where overrides.php says that the reply is empty', function () {
    expect(endpoint('Widgets', overrides: ['emptyReplies' => ['createWidget']]))
        ->toContain('public function create(array $data): void')
        ->toContain('$this->client->send(\'POST\', \'/widgets\', $this->options, data: $data);');
});

it('lists what each method sends, for the tests', function () {
    $endpoints = endpoints();
    $endpoints->build();

    expect($endpoints->operations()->keyBy('operation')->only(['getWidgets', 'updateWidget'])->all())->toBe([
        'getWidgets' => [
            'operation' => 'getWidgets', 'verb' => 'GET', 'path' => '/widgets', 'endpoint' => 'widgets', 'method' => 'getAll',
            'arguments' => [['workspace' => '1']], 'url' => '/widgets', 'returns' => 'Widget', 'list' => true,
        ],
        'updateWidget' => [
            'operation' => 'updateWidget', 'verb' => 'PUT', 'path' => '/widgets/{widget_gid}', 'endpoint' => 'widgets', 'method' => 'update',
            'arguments' => ['1', []], 'url' => '/widgets/1', 'returns' => 'Widget', 'list' => false,
        ],
    ]);
});

it('requires nothing in an update, because Asana changes only what is sent', function () {
    expect(endpoint('Widgets'))
        ->toContain('@param  array{name: string, notes?: string|null, label?: string|array{gid?: string}}  $data')
        ->toContain('@param  array{name?: string, notes?: string|null, label?: string|array{gid?: string}}  $data');
});

it('accepts any filter where overrides.php says that a search takes custom fields', function () {
    expect(endpoint('Widgets', overrides: ['customFieldFilters' => ['getWidgets']]))
        ->toContain('@param  array{limit?: int, workspace: string, modified_since?: \DateTimeInterface|string}|array<string, mixed>  $query');
});

it('accepts date objects for a query option where overrides.php says that it is a date-time', function () {
    expect(endpoint('Widgets', overrides: ['dateTimes' => ['workspace']]))->toContain('workspace: \DateTimeInterface|string,');
});

it('passes on what overrides.php says about the paging of a list', function () {
    expect(endpoint('Widgets', overrides: ['paging' => ['getWidgets' => 'untilEmpty: true']]))
        ->toContain('\'/widgets\', $this->options, query: $query, fields: $fields, untilEmpty: true);');
});
