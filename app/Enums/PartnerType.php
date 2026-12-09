<?php

declare(strict_types=1);

namespace App\Enums;

enum PartnerType: string
{
    case Sponsor = 'sponsor';
    case Partner = 'partner';
    case Collaborator = 'collaborator';
    case Affiliate = 'affiliate';
    case Media = 'media';

    public function label(): string
    {
        return match ($this) {
            self::Sponsor => 'Sponsor',
            self::Partner => 'Partner',
            self::Collaborator => 'Collaborator',
            self::Affiliate => 'Affiliate',
            self::Media => 'Media',
        };
    }
}
