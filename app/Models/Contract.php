<?php

namespace App\Models;

use App\Enums\ContractStatus;
use App\Enums\ContractType;
use App\Services\SalaryHistoryService;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['contract_number', 'employee_id', 'type', 'start_date', 'end_date', 'signed_date', 'status', 'department_id', 'position_id', 'previous_contract_id', 'notes', 'signatures_snapshot', 'document_path'])]
class Contract extends Model
{
    use SoftDeletes;
    
    protected $casts = [
        'type' => ContractType::class,
        'status' => ContractStatus::class,
        'signatures_snapshot' => 'array',
        'start_date' => 'date',
        'end_date' => 'date',
        'signed_date' => 'date',
    ];

    protected static function booted(): void
    {
        static::creating(function (Contract $contract): void {
            if (blank($contract->contract_number)) {
                $contract->contract_number = static::generateContractNumber();
            }

            $contractSetting = ContractSetting::select('hr_name', 'signatures')->firstOrFail();
            $signatures = array_values($contractSetting->signatures ?? []);
            $signatures['hr'] = [
                'name' => $contractSetting->hr_name,
                'position' => 'HRD',
            ];
            $contract->signatures_snapshot = $signatures;
        });

        static::updated(function (Contract $contract): void {
            if ($contract->wasChanged('status')
                && $contract->status === ContractStatus::Active
                && $contract->salary()->exists()) {
                app(SalaryHistoryService::class)->syncFromContract($contract);
            }
        });
    }

    public static function generateContractNumber(): string
    {
        $now = now();
        $romanMonths = ['', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
        $sequence = static::whereYear('created_at', $now->year)->count() + 1;

        return str_pad((string) $sequence, 3, '0', STR_PAD_LEFT)
            .'/DSI-HR/'
            .$romanMonths[$now->month]
            .'/'
            .$now->year;
    }

    public function salary(): HasOne
    {
        return $this->hasOne(ContractSalary::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }
}
