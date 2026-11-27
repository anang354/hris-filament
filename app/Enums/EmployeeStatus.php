<?php
namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum EmployeeStatus: string implements HasLabel
{
    case Active     = 'active';
    case Inactive   = 'inactive';
    case Resigned   = 'resigned';
    case Terminated = 'terminated';
    case Retired    = 'retired';

    // Method untuk mendapatkan label multibahasa
    public function getLabel(): ?string
    {
        return match ($this) {
            self::Active        => __('employees.status.active'),
            self::Inactive      => __('employees.status.inactive'),
            self::Resigned      => __('employees.status.resigned'),
            self::Terminated    => __('employees.status.terminated'),
            self::Retired       => __('employees.status.retired'),
        };
    }
}