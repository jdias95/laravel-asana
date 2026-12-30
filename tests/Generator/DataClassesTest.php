<?php

use Asana\Generator\DataClasses;
use Asana\Generator\Naming;
use Illuminate\Support\Str;

/** @param  array<string, mixed>  $changes */
function dataClasses(array $changes = []): DataClasses
{
    return new DataClasses(spec($changes), new Naming(overrides()), overrides());
}

function widgetClass(): string
{
    $classes = dataClasses();
    $classes->need('WidgetResponse');

    return $classes->build()['src/Data/Widget.php'];
}

it('returns the class name and builds every record it can reach', function () {
    $classes = dataClasses();

    expect($classes->need('WidgetCompact'))->toBe('Widget')
        ->and($classes->build()->keys()->sort()->values()->all())->toBe([
            'src/Data/Gadget.php', 'src/Data/Widget.php', 'src/Data/WidgetBox.php', 'src/Data/WidgetPhoto.php',
        ]);
});

it('always builds the classes that hand-written code needs', function () {
    $classes = new DataClasses(spec(), new Naming(overrides()), overrides(['classes' => ['Gadget']]));

    expect($classes->build())->toHaveKey('src/Data/Gadget.php');
});

it('marks each file as generated', function () {
    expect(widgetClass())
        ->toStartWith("<?php\n\n// Generated from Asana's OpenAPI spec. Do not edit: run \"composer generate\".\n\nnamespace Asana\\Data;\n")
        ->toContain('use Asana\AsanaData;')
        ->toContain('final readonly class Widget extends AsanaData');
});

it('gives each property the type, conversion and sample for its kind', function (string $name, string $declaration, string $conversion, mixed $sample) {
    $classes = dataClasses();
    $classes->need('WidgetResponse');
    $widget = $classes->build()['src/Data/Widget.php'];

    expect($widget)->toContain("{$declaration} \${$name};")->toContain("\$this->{$name} = \$this->{$conversion};")
        ->and($classes->samples()['Widget'][$name])->toBe($sample);
})->with([
    ['gid', 'public string', "requiredString('gid')", 'text'],
    ['status', 'public ?string', "string('status')", 'text'],
    ['due_on', 'public ?string', "string('due_on')", 'text'],
    ['created_at', 'public ?CarbonImmutable', "dateTime('created_at')", '2026-01-02T03:04:05.000Z'],
    ['size', 'public ?int', "integer('size')", 7],
    ['weight', 'public int|float|null', "number('weight')", 1.5],
    ['active', 'public ?bool', "boolean('active')", true],
    ['parent', 'public ?Widget', "object('parent', Widget::class)", ['gid' => '1']],
    ['box', 'public ?WidgetBox', "object('box', WidgetBox::class)", ['gid' => '1']],
    ['children', "/** @var Collection<int, Widget> */\n    public Collection", "objects('children', Widget::class)", [['gid' => '1']]],
    ['photos', "/** @var Collection<int, WidgetPhoto> */\n    public Collection", "objects('photos', WidgetPhoto::class)", [['gid' => '1']]],
    ['tags', "/** @var Collection<int, string> */\n    public Collection", "strings('tags')", ['text']],
    ['ratings', "/** @var array<array-key, mixed> */\n    public array", "items('ratings')", ['text']],
    ['settings', "/** @var array<array-key, mixed> */\n    public array", "items('settings')", ['text']],
    ['anything', 'public mixed', "raw('anything')", 'text'],
]);

it('requires an ID only from named records', function () {
    $classes = dataClasses();
    $classes->need('WidgetResponse');

    expect($classes->build()['src/Data/WidgetBox.php'])->toContain('public ?string $gid;');
});

it('leaves out names that cannot be properties', function () {
    expect(Str::substrCount(widgetClass(), '$attributes;'))->toBe(0)
        ->and(widgetClass())->not->toContain('size.unit');
});

it('lists the identity first and the rest alphabetically', function () {
    expect(Str::matchAll('/^    public [^(\n]+ \$(\w+);$/m', widgetClass())->all())->toBe([
        'gid', 'resource_type', 'name', 'active', 'anything', 'box', 'children', 'created_at', 'due_on', 'gadget',
        'notes', 'parent', 'photos', 'ratings', 'settings', 'size', 'status', 'tags', 'weight',
    ]);
});

it('refuses a record without properties', function () {
    $classes = dataClasses();
    $classes->need('EmptyResponse');

    expect(fn () => $classes->build())->toThrow(RuntimeException::class, 'Empty has no properties');
});

it('refuses two different records with one name', function () {
    $classes = dataClasses(['components.schemas.WidgetBox' => ['type' => 'object', 'properties' => ['gid' => ['type' => 'string']]]]);
    $classes->need('WidgetBox');
    $classes->need('WidgetResponse');

    expect(fn () => $classes->build())->toThrow(RuntimeException::class, 'WidgetBox');
});

it('accepts a record without a gid where overrides.php says so', function () {
    $classes = new DataClasses(spec(), new Naming(overrides()), overrides(['optionalGid' => ['Widget']]));
    $classes->need('Widget');

    expect($classes->build()['src/Data/Widget.php'])->toContain('public ?string $gid;')->toContain("\$this->string('gid')");
});

it('reads text as a date-time where overrides.php says so', function () {
    $classes = new DataClasses(spec(), new Naming(overrides()), overrides(['dateTimes' => ['Widget.status']]));
    $classes->need('Widget');

    expect($classes->build()['src/Data/Widget.php'])->toContain('public ?CarbonImmutable $status;')->toContain("\$this->dateTime('status')")
        ->and($classes->samples()['Widget'])->status->toBe('2026-01-02T03:04:05.000Z')->notes->toBe('text');
});
