<?php

namespace App\Enums;

enum LicenseType: string
{
    case Regular = 'regular';
    case Extended = 'extended';

    public function label(): string
    {
        return match ($this) {
            self::Regular => 'Regular License',
            self::Extended => 'Extended License',
        };
    }
}
