<?php

namespace App\Enums;

enum AcademicLevel: string
{
    case Undergrad = 'Undergrad';
    case Grad = 'Grad';
    case VetMed = 'VetMed';
    case MBA = 'MBA';
    case PhD = 'PhD';

    public function label(): string
    {
        return match($this) {
            self::Undergrad => 'Undergraduate',
            self::Grad => 'Graduate',
            self::VetMed => 'Veterinary Medicine',
            self::MBA => 'MBA',
            self::PhD => 'PhD',
        };
    }
}
