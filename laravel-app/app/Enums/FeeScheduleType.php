<?php

namespace App\Enums;

enum FeeScheduleType: string
{
    case Base = 'base';
    case Multiplier = 'multiplier';
    case Fixed = 'fixed';

    public function label(): string
    {
        return match($this) {
            self::Base => 'Base (Direct Value)',
            self::Multiplier => 'Multiplier',
            self::Fixed => 'Fixed Dollar Amount',
        };
    }
}
