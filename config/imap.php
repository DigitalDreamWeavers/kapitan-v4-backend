<?php

return [
    "default" => [
        'host' => env('IMAP_HOST', 'imap.hostinger.com'),
        'port' => env('IMAP_PORT', 993),
        'encryption' => env('IMAP_ENCRYPTION', 'ssl'),
        'authentication' => env('IMAP_AUTH', 'password'),
    ],
];
