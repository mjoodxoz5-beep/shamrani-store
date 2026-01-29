<?php

return [

    'show_warnings' => false,

    'public_path' => null,

    'convert_entities' => true,

    'options' => [
        'font_dir' => storage_path('fonts/'),
        'font_cache' => storage_path('fonts/'),
        'temp_dir' => storage_path('fonts/'),
        'default_font' => 'cairo',

        'isHtml5ParserEnabled' => true,
        'isRemoteEnabled' => true,
    ],

    'font_family' => [
        'cairo' => [
            'R' => 'Cairo-Regular.ttf',
            'B' => 'Cairo-Bold.ttf',
        ],
    ],

];
