<?php

namespace App\Enums;

enum ResidencyStatus: string
{
    case Resident = 'Resident';
    case NonResident = 'Non-Resident';
    case Intl = 'Intl';

    public function label(): string
    {
        return match($this) {
            self::Resident => 'Resident',
            self::NonResident => 'Non-Resident',
            self::Intl => 'International',
        };
    }
}
