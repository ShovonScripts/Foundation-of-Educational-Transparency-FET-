<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Image Sizes
    |--------------------------------------------------------------------------
    |
    | Define the default image sizes generated for every uploaded image.
    | The 'original' size is always stored as uploaded.
    | Add or remove sizes as needed for your responsive breakpoints.
    |
    */

    'sizes' => [
        'thumbnail' => [
            'width' => 150,
            'height' => 150,
            'crop' => true,
            'quality' => 80,
            'label' => 'Thumbnail (150×150)',
        ],
        'medium' => [
            'width' => 640,
            'height' => null,
            'crop' => false,
            'quality' => 85,
            'label' => 'Medium (640px)',
        ],
        'large' => [
            'width' => 1200,
            'height' => null,
            'crop' => false,
            'quality' => 85,
            'label' => 'Large (1200px)',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | WebP Conversion
    |--------------------------------------------------------------------------
    |
    | Whether to generate WebP versions for each processed size.
    |
    */

    'webp' => [
        'enabled' => true,
        'quality' => 80,
    ],

    /*
    |--------------------------------------------------------------------------
    | Responsive Image Component Defaults
    |--------------------------------------------------------------------------
    |
    | Default attributes for the <x-image> Blade component.
    |
    */

    'component' => [
        'lazy_loading' => true,
        'sizes_attr' => '(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 33vw',
        'default_alt' => '',
    ],
];
