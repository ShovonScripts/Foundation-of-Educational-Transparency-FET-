<?php

declare(strict_types=1);

namespace App\Enums;

enum TestimonialStatus: string
{
    case Draft = 'draft';
    case Published = 'published';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Published => 'Published',
        };
    }

    public static function publishedStatus(): string
    {
        return self::Published->value;
    }
}
