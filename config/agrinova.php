<?php

return [

    /*
    |--------------------------------------------------------------------------
    | AgriNova Application Configuration
    |--------------------------------------------------------------------------
    |
    | Central config for all AgriNova-specific settings that don't belong
    | in the database settings table (these are code-level, not UI-editable).
    |
    */

    'name'    => env('APP_NAME', 'AgriNova Enterprises Limited'),
    'version' => '1.0.0',

    /*
    |--------------------------------------------------------------------------
    | Branding
    |--------------------------------------------------------------------------
    */

    'brand' => [
        'primary' => '#009444',   // AgriNova Green
        'gold'    => '#DDA827',   // AgriNova Gold
        'brown'   => '#603913',   // Earth Brown
    ],

    /*
    |--------------------------------------------------------------------------
    | Media Upload Constraints
    |--------------------------------------------------------------------------
    */

    'media' => [
        'max_size_mb'      => 10,
        'allowed_mimes'    => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'pdf', 'doc', 'docx'],
        'image_mimes'      => ['jpg', 'jpeg', 'png', 'webp', 'gif'],
        'max_image_width'  => 1920,    // Pixels — images larger than this are resized on upload
        'thumbnail_width'  => 400,
    ],

    /*
    |--------------------------------------------------------------------------
    | Pagination Defaults
    |--------------------------------------------------------------------------
    */

    'pagination' => [
        'admin'       => 20,
        'blog'        => 12,
        'services'    => 9,
        'projects'    => 9,
        'media'       => 30,
    ],

    /*
    |--------------------------------------------------------------------------
    | Contact Form
    |--------------------------------------------------------------------------
    */

    'contact' => [
        'throttle_attempts' => 3,     // per 5 minutes
        'notify_email'      => env('CONTACT_NOTIFY_EMAIL', env('MAIL_FROM_ADDRESS')),
    ],

    /*
    |--------------------------------------------------------------------------
    | Admin
    |--------------------------------------------------------------------------
    */

    'admin' => [
        'items_per_page'     => 20,
        'activity_log_days'  => 90,   // keep logs for N days
        'session_timeout'    => 120,  // minutes before re-auth required
    ],

    /*
    |--------------------------------------------------------------------------
    | Cache TTLs (seconds)
    |--------------------------------------------------------------------------
    */

    'cache' => [
        'settings'     => 3600,    // 1 hour
        'homepage'     => 1800,    // 30 min
        'services'     => 3600,
        'sitemap'      => 86400,   // 24 hours
    ],

];
