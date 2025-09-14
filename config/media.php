<?php

return [
    'allowed_types' => [
        'image',
        'video',
        'audio',
        'graph',
        'file',
    ],

    'repository' => [
        'driver' => env('MEDIA_REPOSITORY', 'json_file'),
        'json_file' => [
            'path' => env('MEDIA_JSON_PATH', storage_path('app/media.json')),
        ],
        'sqlite' => [
            'path' => env('MEDIA_SQLITE_PATH', storage_path('app/media.sqlite')),
        ],
    ],
];
