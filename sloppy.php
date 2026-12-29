<?php

return [
    'paths' => ['src', 'generator'],

    // Generated code is repetitive on purpose.
    'exclude' => ['src/Endpoints/*', 'src/Data/*', 'src/Facades/*', 'src/ProvidesEndpoints.php'],

    'fail_on' => 'medium',
];
