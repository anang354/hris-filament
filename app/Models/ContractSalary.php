<?php

namespace App\Models;

use App\Enums\ContractStatus;
use App\Services\SalaryHistoryService;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['contract_id', 'basic_salary', 'allowance_position', 'allowance_language', 'allowance_transport', 'unfix_allowance', 'total_fixed'])]
class ContractSalary extends Model
{
    protected static function booted(): void
    {
        static::saved(function (ContractSalary $salary): void {
            $contract = $salary->contract()->first();

            if ($contract && $contract->status === ContractStatus::Active) {
                app(SalaryHistoryService::class)->syncFromContract($contract);
            }
        });
    }

    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class);
    }
}
