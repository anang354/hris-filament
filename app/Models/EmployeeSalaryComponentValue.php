<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['employee_salary_history_id',
        'salary_component_id',
        'amount',
        'notes',])]
class EmployeeSalaryComponentValue extends Model
{
    protected $cast = [
        'amount' => 'decimal:2'
    ];
    public function salaryHistory(): BelongsTo
    {
        return $this->belongsTo(EmployeeSalaryHistory::class, 'employee_salary_history_id');
    }

    public function component(): BelongsTo
    {
        return $this->belongsTo(SalaryComponent::class, 'salary_component_id');
    }
}
