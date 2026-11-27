<?php
namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum EducationLevel: string implements HasLabel
{
    case HighSchool = 'high_school';
    case Diploma    = 'diploma';
    case Bachelor   = 'bachelor';
    case Master     = 'master';
    case Doctorate  = 'doctorate';

    // Method untuk mendapatkan label multibahasa
    public function getLabel(): ?string
    {
        return match ($this) {
            self::HighSchool=> __('employees.education_level.high_school'),
            self::Diploma   => __('employees.education_level.diploma'),
            self::Bachelor  => __('employees.education_level.bachelor'),
            self::Master    => __('employees.education_level.master'),
            self::Doctorate => __('employees.education_level.doctorate'),
        };
    }
}