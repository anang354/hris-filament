<?php
namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum ComponentType: string implements HasLabel, HasColor
{
    case Earning                = 'earning';
    case Deduction              = 'deduction';
    case Benefit                = 'benefit';
    case EmployerContribution   = 'employer_contribution';

    // Method untuk mendapatkan label multibahasa
    public function getLabel(): ?string
    {
        return match ($this) {
            self::Earning => __('salary-components.component_types.earning'),
            self::Deduction   => __('salary-components.component_types.deduction'),
            self::Benefit  => __('salary-components.component_types.benefit'),
            self::EmployerContribution    => __('salary-components.component_types.employer_contribution'),
        };
    }
    public function getColor(): ?string 
    {
        return match ($this) {
            self::Earning   => 'success',
            self::Deduction => 'danger',
            self::Benefit   => 'info',
            self::EmployerContribution   => 'warning',
        };
    }
}