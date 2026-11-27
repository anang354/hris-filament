<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['employee_id', 'source', 'contract_id', 'effective_date', 'end_date', 'basic_salary', 'allowance_position', 'allowance_language', 'allowance_transport', 'unfix_allowance', 'total_fixed', 'is_active', 'reason', 'notes'])]
class EmployeeSalaryHistory extends Model
{
    //
    protected $casts = [
        'effective_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class)->withTrashed();
    }

    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class)->withTrashed();
    }
    public function componentValues(): HasMany
    {
        return $this->hasMany(EmployeeSalaryComponentValue::class, 'employee_salary_history_id');
    }

    /**
     * Ambil nilai komponen berdasarkan kode, misal 'BASIC' atau 'ALLOW_KOMPUTASI'.
     */
    public function componentValue(string $code): ?EmployeeSalaryComponentValue
    {
        return $this->componentValues()
            ->whereHas('component', fn ($q) => $q->where('code', $code))
            ->first();
    }
}
