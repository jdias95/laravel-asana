<?php

// Generated from Asana's OpenAPI spec. Do not edit: run "composer generate".

namespace JDias95\LaravelAsana\Data;

use Illuminate\Support\Collection;
use JDias95\LaravelAsana\AsanaData;

final readonly class CustomField extends AsanaData
{
    public string $gid;

    public ?string $resource_type;

    public ?string $name;

    public ?string $asana_created_field;

    public ?User $created_by;

    public ?string $currency_code;

    public ?string $custom_label;

    public ?string $custom_label_position;

    public ?CustomFieldDateValue $date_value;

    public ?string $default_access_level;

    public ?string $description;

    public ?string $display_value;

    public ?bool $enabled;

    /** @var Collection<int, EnumOption> */
    public Collection $enum_options;

    public ?EnumOption $enum_value;

    public ?string $format;

    public ?bool $has_notifications_enabled;

    public ?string $html_text_value;

    public ?string $id_prefix;

    /** @var Collection<int, string> */
    public Collection $input_restrictions;

    public ?bool $is_formula_field;

    public ?bool $is_global_to_workspace;

    public ?bool $is_lookup_field;

    public ?bool $is_value_read_only;

    /** @var Collection<int, EnumOption> */
    public Collection $multi_enum_values;

    public int|float|null $number_value;

    /** @var Collection<int, User> */
    public Collection $people_value;

    public ?int $precision;

    public ?string $privacy_setting;

    /** @var Collection<int, Reference> */
    public Collection $reference_value;

    public ?string $representation_type;

    public ?string $resource_subtype;

    public ?string $text_value;

    public ?string $type;

    /** @param  array<string, mixed>  $attributes */
    public function __construct(array $attributes)
    {
        parent::__construct($attributes);

        $this->gid = $this->requiredString('gid');
        $this->resource_type = $this->string('resource_type');
        $this->name = $this->string('name');
        $this->asana_created_field = $this->string('asana_created_field');
        $this->created_by = $this->object('created_by', User::class);
        $this->currency_code = $this->string('currency_code');
        $this->custom_label = $this->string('custom_label');
        $this->custom_label_position = $this->string('custom_label_position');
        $this->date_value = $this->object('date_value', CustomFieldDateValue::class);
        $this->default_access_level = $this->string('default_access_level');
        $this->description = $this->string('description');
        $this->display_value = $this->string('display_value');
        $this->enabled = $this->boolean('enabled');
        $this->enum_options = $this->objects('enum_options', EnumOption::class);
        $this->enum_value = $this->object('enum_value', EnumOption::class);
        $this->format = $this->string('format');
        $this->has_notifications_enabled = $this->boolean('has_notifications_enabled');
        $this->html_text_value = $this->string('html_text_value');
        $this->id_prefix = $this->string('id_prefix');
        $this->input_restrictions = $this->strings('input_restrictions');
        $this->is_formula_field = $this->boolean('is_formula_field');
        $this->is_global_to_workspace = $this->boolean('is_global_to_workspace');
        $this->is_lookup_field = $this->boolean('is_lookup_field');
        $this->is_value_read_only = $this->boolean('is_value_read_only');
        $this->multi_enum_values = $this->objects('multi_enum_values', EnumOption::class);
        $this->number_value = $this->number('number_value');
        $this->people_value = $this->objects('people_value', User::class);
        $this->precision = $this->integer('precision');
        $this->privacy_setting = $this->string('privacy_setting');
        $this->reference_value = $this->objects('reference_value', Reference::class);
        $this->representation_type = $this->string('representation_type');
        $this->resource_subtype = $this->string('resource_subtype');
        $this->text_value = $this->string('text_value');
        $this->type = $this->string('type');
    }
}
