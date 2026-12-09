<?php

declare(strict_types=1);

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class SiteSettings extends Settings
{
    public string $site_name;

    public string $site_tagline;

    public string $site_description;

    public string $contact_address;

    public string $contact_phone;

    public string $contact_email;

    public string $social_facebook;

    public string $social_twitter;

    public string $social_linkedin;

    public string $social_youtube;

    public string $footer_description;

    public string $footer_copyright;

    public static function group(): string
    {
        return 'site';
    }
}
