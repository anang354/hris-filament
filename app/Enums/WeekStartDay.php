<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum WeekStartDay: int implements HasLabel
{
    case Senin  = 1;
    case Selasa = 2;
    case Rabu   = 3;
    case Kamis  = 4;
    case Jumat  = 5;
    case Sabtu  = 6;
    case Minggu = 7;
    public function getLabel(): ?string
    {
        return match ($this) {
            self::Senin => 'Senin',
            self::Selasa => 'Selasa',
            self::Rabu => 'Rabu',
            self::Kamis => 'Kamis',
            self::Jumat => 'Jumat',
            self::Sabtu => 'Sabtu',
            self::Minggu => 'Minggu',
        };
    }
}