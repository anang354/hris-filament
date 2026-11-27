<?php
namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;
use Override;

enum ContractStatus: string implements HasLabel, HasColor
{
    case Draft      = 'draft';
    case Active     = 'active';
    case Expired    = 'expired';
    case Terminated = 'terminated';

    // Method untuk mendapatkan label multibahasa
    public function getLabel(): ?string
    {
        return match ($this) {
            self::Draft=> __('contracts.contract_status.draft'),
            self::Active   => __('contracts.contract_status.active'),
            self::Expired  => __('contracts.contract_status.expired'),
            self::Terminated    => __('contracts.contract_status.terminated'),
        };
    }
    #[Override]
    public function getColor(): string|array|null
    {
        return match($this) {
            self::Draft => 'warning',
            self::Active => 'success',
            self::Expired => 'danger',
            self::Terminated => 'info',
        };
    }
}