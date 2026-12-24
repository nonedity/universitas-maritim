<?php

return [

    'admin' => [
        'name' => env('ADMIN_NAME', 'Administrator'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    'editor' => [
        'name' => env('EDITOR_NAME', 'Editor'),
        'email' => env('EDITOR_EMAIL'),
        'password' => env('EDITOR_PASSWORD'),
    ],

];
