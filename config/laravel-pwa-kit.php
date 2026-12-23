<?php

return [
    'enable_pwa' => true,
    'install-toast-show' => true,
    'manifest' => [
        'name' => 'النوت المحاسبية',
        'short_name' => 'Notes',
        'start_url' => '/login',
        'scope' => '/',
        'display' => 'standalone',
        'theme_color' => '#6366f1',
        'background_color' => '#ffffff',
        'description' => 'نظام إدارة النوت المحاسبية',
        'icons' => [
            [
                'src' => '/Enjaz-512.png',
                'sizes' => '512x512',
                'type' => 'image/png',
                'purpose' => 'any maskable'
            ],
        ],
    ],
    'livewire-app' => false,
];
