<?php

namespace App\Models;

use App\Enums\ComponentCategory;
use App\Enums\ComponentType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['code', 'name', 'type', 'category', 'is_taxable', 'is_bpjs_tk_base', 'is_bpjs_kes_base', 'is_thr_base', 'calculation_type', 'default_amount', 'formula', 'is_active', 'sort_order', 'description'])]
class SalaryComponent extends Model
{
    use SoftDeletes;

    protected $casts = [
        'is_taxable'        => 'boolean',
        'is_bpjs_tk_base'   => 'boolean',
        'is_bpjs_kes_base'  => 'boolean',
        'is_thr_base'       => 'boolean',
        'is_active'         => 'boolean',
        'default_amount'    => 'decimal:2',
        'sort_order'        => 'integer',
        'type'              => ComponentType::class,
        'category'          => ComponentCategory::class,
    ];
    public function employeeValues(): HasMany
    {
        return $this->hasMany(EmployeeSalaryComponentValue::class, 'salary_component_id');
    }
}
