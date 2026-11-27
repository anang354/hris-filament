<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum MaritalStatus: string implements HasLabel
{
    case Single = 'single';
    case Married = 'married';
    case Divorced = 'divorced';
    case Widowed = 'widowed';
    case Unknown = 'unknown';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Single => __('employees.marital_status.single'),
            self::Married => __('employees.marital_status.married'),
            self::Divorced => __('employees.marital_status.divorced'),
            self::Widowed => __('employees.marital_status.widowed'),
            self::Unknown => __('employees.marital_status.unknown'),
        };
    }
}