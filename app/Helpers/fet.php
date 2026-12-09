<?php

use Illuminate\Support\Facades\Route;

if (! function_exists('isActiveRoute')) {
    function isActiveRoute(string $route, string $output = 'active'): string
    {
        return Route::is($route) ? $output : '';
    }
}

if (! function_exists('site_config')) {
    function site_config(?string $key = null, mixed $default = null): mixed
    {
        if ($key === null) {
            return config('fet');
        }

        return config("fet.{$key}", $default);
    }
}

if (! function_exists('asset_url')) {
    function asset_url(string $path): string
    {
        return asset("images/{$path}");
    }
}

if (! function_exists('fileIcon')) {
    function fileIcon(string $type, string $size = 'w-10 h-10'): string
    {
        $icon = match ($type) {
            'pdf' => '<svg class="'.$size.' text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/><text x="12" y="16" text-anchor="middle" font-size="7" font-weight="bold" fill="currentColor">PDF</text></svg>',
            'doc' => '<svg class="'.$size.' text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/><text x="12" y="16" text-anchor="middle" font-size="6" font-weight="bold" fill="currentColor">DOC</text></svg>',
            'xls' => '<svg class="'.$size.' text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/><text x="12" y="16" text-anchor="middle" font-size="7" font-weight="bold" fill="currentColor">XLS</text></svg>',
            'ppt' => '<svg class="'.$size.' text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/><text x="12" y="16" text-anchor="middle" font-size="6" font-weight="bold" fill="currentColor">PPT</text></svg>',
            'zip' => '<svg class="'.$size.' text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>',
            'video' => '<svg class="'.$size.' text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>',
            'default' => '<svg class="'.$size.' text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>',
        };

        // For non-image types, scale the icon to fill the container
        if ($type === 'pdf' || $type === 'doc' || $type === 'xls' || $type === 'ppt' || $type === 'zip' || $type === 'video') {
            return $icon;
        }

        return $icon;
    }
}
