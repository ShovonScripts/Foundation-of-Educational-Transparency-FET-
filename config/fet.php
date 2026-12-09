<?php

return [
    // ─── General ───────────────────────────────────────
    'name' => env('FET_SITE_NAME', 'Foundation of Educational Transparency'),
    'short_name' => env('FET_SHORT_NAME', 'FET'),
    'tagline' => env('FET_TAGLINE', 'Promoting Educational Transparency in Bangladesh'),
    'description' => env('FET_DESCRIPTION', 'A nonprofit educational organization based in Dhaka, Bangladesh.'),
    'logo' => env('FET_LOGO'),
    'favicon' => env('FET_FAVICON'),
    'organization_since' => env('FET_ORGANIZATION_SINCE'),

    // ─── Contact ───────────────────────────────────────
    'contact' => [
        'address' => env('FET_ADDRESS', 'Dhaka, Bangladesh'),
        'google_map' => env('FET_GOOGLE_MAP'),
        'phone' => env('FET_PHONE'),
        'mobile' => env('FET_MOBILE'),
        'whatsapp' => env('FET_WHATSAPP'),
        'email' => env('FET_EMAIL', 'info@fet.org.bd'),
        'office_hours' => env('FET_OFFICE_HOURS'),
        'emergency_contact' => env('FET_EMERGENCY_CONTACT'),
    ],

    // ─── Social Media ──────────────────────────────────
    'social' => [
        'facebook' => env('FET_FACEBOOK', '#'),
        'instagram' => env('FET_INSTAGRAM'),
        'linkedin' => env('FET_LINKEDIN', '#'),
        'youtube' => env('FET_YOUTUBE', '#'),
        'x' => env('FET_X'),
        'tiktok' => env('FET_TIKTOK'),
        'threads' => env('FET_THREADS'),
    ],

    // ─── Header ────────────────────────────────────────
    'header' => [
        'sticky' => env('FET_HEADER_STICKY', true),
        'transparent' => env('FET_HEADER_TRANSPARENT', true),
        // When true, the fixed header hides while scrolling down.
        'hide_on_scroll' => env('FET_HEADER_HIDE_ON_SCROLL', false),
    ],

    // ─── Homepage ──────────────────────────────────────
    'homepage' => [
        'hero_title' => env('FET_HERO_TITLE'),
        'hero_subtitle' => env('FET_HERO_SUBTITLE'),
        'hero_button_text' => env('FET_HERO_BUTTON_TEXT'),
        'hero_button_url' => env('FET_HERO_BUTTON_URL'),
        'hero_image' => env('FET_HERO_IMAGE'),
        'meta_description' => env('FET_HOMEPAGE_META_DESCRIPTION'),
    ],

    // ─── SEO ───────────────────────────────────────────
    'seo' => [
        'meta_title' => env('FET_SEO_META_TITLE'),
        'meta_description' => env('FET_SEO_META_DESCRIPTION'),
        'meta_keywords' => env('FET_SEO_META_KEYWORDS'),
        'og_image' => env('FET_SEO_OG_IMAGE'),
        'canonical_url' => env('FET_SEO_CANONICAL_URL'),
        'google_analytics_id' => env('FET_GA_ID'),
        'google_search_console' => env('FET_GOOGLE_SEARCH_CONSOLE'),
        'facebook_pixel' => env('FET_FACEBOOK_PIXEL'),
        'robots_meta' => env('FET_ROBOTS_META', 'index,follow'),
    ],

    // ─── Email ─────────────────────────────────────────
    'email' => [
        'mail_from_name' => env('FET_MAIL_FROM_NAME'),
        'mail_from_address' => env('FET_MAIL_FROM_ADDRESS'),
        'reply_to' => env('FET_REPLY_TO'),
    ],

    // ─── Branding ──────────────────────────────────────
    'branding' => [
        'primary_color' => env('FET_PRIMARY_COLOR', '#2E7D32'),
        'secondary_color' => env('FET_SECONDARY_COLOR'),
        'accent_color' => env('FET_ACCENT_COLOR', '#F57C00'),
    ],

    // ─── Footer ────────────────────────────────────────
    'footer' => [
        'description' => env('FET_FOOTER_DESCRIPTION', 'Foundation of Educational Transparency (FET) is dedicated to promoting transparency and quality in education across Bangladesh.'),
        'copyright' => env('FET_FOOTER_COPYRIGHT', '© '.date('Y').' Foundation of Educational Transparency. All rights reserved.'),
        'programs' => [
            'Awareness Campaigns' => 'programs',
            'Research & Policy' => 'programs',
            'Community Outreach' => 'programs',
            'Educational Workshops' => 'programs',
        ],
    ],

    // ─── Navigation ────────────────────────────────────
    'navigation' => [
        ['label' => 'Home', 'route' => 'home', 'icon' => 'heroicon-o-home'],
        ['label' => 'About', 'route' => 'about', 'icon' => 'heroicon-o-information-circle'],
        ['label' => 'Programs', 'route' => 'programs', 'icon' => 'heroicon-o-academic-cap'],
        ['label' => 'PEN', 'route' => 'pen', 'icon' => 'heroicon-o-book-open'],
        ['label' => 'Media', 'route' => 'blog', 'icon' => 'heroicon-o-newspaper'],
        ['label' => 'Contact', 'route' => 'contact', 'icon' => 'heroicon-o-envelope'],
    ],

    // ─── Navigation Dropdowns ───────────────────────────
    'navigation_dropdowns' => [
        'about' => ['route' => 'about', 'children' => [
            ['label' => 'Overview', 'route' => 'about'],
            ['label' => 'Mission & Vision', 'route' => 'about.mission'],
        ]],
        'programs' => ['route' => 'programs', 'children' => [
            ['label' => 'Programs', 'route' => 'programs'],
            ['label' => 'Events', 'route' => 'events'],
        ]],
        'pen' => ['route' => 'pen', 'children' => [
            ['label' => 'About PEN', 'route' => 'pen'],
            ['label' => 'PEN Feed', 'route' => 'pen.feed'],
        ]],
        'blog' => ['route' => 'blog', 'children' => [
            ['label' => 'Blog', 'route' => 'blog'],
            ['label' => 'FET News', 'route' => 'news'],
            ['label' => 'Video News', 'route' => 'videos'],
        ]],
    ],
];
