<?php
namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum ComponentCategory: string implements HasLabel
{
    case Fixed      = 'fixed';
    case Variable   = 'variable';
    case Statutory  = 'statutory';
    case Attendance = 'attendance';
    case Overtime   = 'overtime';

    // Method untuk mendapatkan label multibahasa
    public function getLabel(): ?string
    {
        return match ($this) {
            self::Fixed => __('salary-components.component_category.fixed'),
            self::Variable   => __('salary-components.component_category.variable'),
            self::Statutory  => __('salary-components.component_category.statutory'),
            self::Attendance    => __('salary-components.component_category.attendance'),
            self::Overtime    => __('salary-components.component_category.overtime'),
        };
    }
}
