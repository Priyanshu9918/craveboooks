<?php

return [
    'admin' => [
        'name' => env('ADMIN_NAME', 'CraveBooks Admin'),
        'email' => env('ADMIN_EMAIL', 'admin@cravebooks.test'),
        'password' => env('ADMIN_PASSWORD', 'AdminBooks123!'),
    ],
    'demo_author' => [
        'name' => env('DEMO_AUTHOR_NAME', 'Maya Linden'),
        'email' => env('DEMO_AUTHOR_EMAIL', 'maya@cravebooks.test'),
        'password' => env('DEMO_AUTHOR_PASSWORD', 'AuthorBooks123!'),
    ],
];
