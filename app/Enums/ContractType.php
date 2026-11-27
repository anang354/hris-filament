<?php
namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum ContractType: string implements HasLabel
{
    case JobTraining    = 'job_training';
    case Pkwt           = 'pkwt';
    case Permanent      = 'permanent';
    case Internship     = 'internship';
    case Probation      = 'probation';
    case Other          = 'other';

    // Method untuk mendapatkan label multibahasa
    public function getLabel(): ?string
    {
        return match ($this) {
            self::JobTraining=> __('contracts.contract_types.job_training'),
            self::Pkwt   => __('contracts.contract_types.pkwt'),
            self::Permanent  => __('contracts.contract_types.permanent'),
            self::Internship    => __('contracts.contract_types.internship'),
            self::Probation => __('contracts.contract_types.probation'),
            self::Other => __('contracts.contract_types.other'),
        };
    }
}