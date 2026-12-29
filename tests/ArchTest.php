<?php

$replaced = [
    // Laravel helpers with a facade or support class
    'app', 'resolve', 'config', 'route', 'url', 'event', 'dispatch', 'cache', 'now', 'today', 'response', 'request',
    'encrypt', 'decrypt', 'logger', 'str', 'collect', 'blank', 'filled', 'data_get', 'data_set',
    // PHP functions with an Arr, Collection, Str or File method
    'array_map', 'array_filter', 'array_key_exists', 'array_keys', 'array_values', 'array_merge', 'array_column',
    'array_unique', 'in_array', 'implode', 'explode', 'sort', 'ksort', 'usort', 'uksort', 'str_replace', 'str_contains',
    'str_starts_with', 'str_ends_with', 'strtolower', 'strtoupper', 'ucfirst', 'lcfirst', 'ucwords', 'substr', 'strlen',
    'trim', 'rtrim', 'ltrim', 'preg_match', 'preg_match_all', 'preg_replace', 'preg_replace_callback', 'basename',
    'file_get_contents', 'file_put_contents', 'is_file', 'mkdir',
    // Debugging
    'dd', 'dump', 'ray', 'var_dump',
];

// expect([...])->not->toBeUsedIn() fails only when every function is used, so keep this form.
arch('the package uses facades and support classes')
    ->expect('JDias95\LaravelAsana')
    ->not->toUse($replaced);

arch('the generator uses facades and support classes')
    ->expect('JDias95\LaravelAsana\Generator')
    ->not->toUse($replaced);
