<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum Timezone: string implements HasLabel
{
    case Jakarta = 'Asia/Jakarta';
    case Makassar = 'Asia/Makassar';
    case Jayapura = 'Asia/Jayapura';
    public function getLabel(): ?string
    {
        return match ($this) {
            self::Jakarta => 'Asia/Jakarta',
            self::Makassar => 'Asia/Makassar',
            self::Jayapura => 'Asia/Jayapura',
        };
    }
}