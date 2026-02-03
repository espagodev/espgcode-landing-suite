<?php

return [
    // Route group prefix for admin pages
    'route_prefix' => env('LANDING_SUITE_ROUTE_PREFIX', 'admin/landing'),

    // Middleware stack for admin pages
    'middleware' => ['web', 'auth'],

    // Layout used by package admin views (you can override in host app)
    'layout' => env('LANDING_SUITE_LAYOUT', 'layouts.app'),

    // Enable permission checks (spatie/laravel-permission)
    'permissions_enabled' => true,

    // Permission names used by the package
    'permissions' => [
        'sliders_view'   => 'landing.sliders.view',
        'sliders_create' => 'landing.sliders.create',
        'sliders_update' => 'landing.sliders.update',
        'sliders_delete' => 'landing.sliders.delete',
        'slides_manage'  => 'landing.slides.manage'
    ],

    // Upload disk and base directory for slide images
    'uploads' => [
        'disk' => env('LANDING_SUITE_DISK', 'public'),
        'dir'  => env('LANDING_SUITE_DIR', 'landing/slides'),
    ],
];
