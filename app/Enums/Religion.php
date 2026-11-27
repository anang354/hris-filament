<?php
namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum Religion: string implements HasLabel
{
    case Islam = 'Islam';
    case Christian = 'Kristen';
    case Catholic = 'Katholik';
    case Hindu = 'Hindu';
    case Buddha = 'Buddha';

    // Method untuk mendapatkan label multibahasa
    public function getLabel(): ?string
    {
        return match ($this) {
            self::Islam => __('employees.religion.islam'),
            self::Christian => __('employees.religion.christian'),
            self::Catholic => __('employees.religion.catholic'),
            self::Hindu => __('employees.religion.hindu'),
            self::Buddha => __('employees.religion.buddha'),
        };
    }
}