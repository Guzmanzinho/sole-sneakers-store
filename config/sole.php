<?php

return [
    'imagem_driver' => env('SOLE_IMAGE_DRIVER', 'cloudinary'),
    'cloudinary_url' => env('CLOUDINARY_URL'),
    'contacto_email' => env('SOLE_CONTACT_EMAIL'),
    'contacto_visivel' => env('SOLE_PUBLIC_EMAIL', 'contacto@sole.example'),
    'demo' => env('SOLE_DEMO', true),
    'contas' => [
        'admin' => ['email' => env('SOLE_ADMIN_EMAIL'), 'password' => env('SOLE_ADMIN_PASSWORD')],
        'cliente' => ['email' => env('SOLE_CLIENT_EMAIL'), 'password' => env('SOLE_CLIENT_PASSWORD')],
    ],
];
