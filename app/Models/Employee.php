<?php

namespace App\Models;

use App\Enums\EmployeeStatus;
use App\Enums\Gender;
use App\Enums\Religion;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

#[Fillable([
    'nip', 'nik', 'npwp', 'bpjs_tk_number', 'bpjs_ks_number', 'full_name', 'gender', 'birth_place', 'birth_date', 'religion', 'marital_status', 'mothers_name', 'blood', 'dependents_count', 'email', 'phone', 'ktp_address', 'current_address', 'department_id', 'position_id', 'join_date', 'exit_date', 'exit_reason', 'status', 'emergency_contact_name', 'emergency_contact_phone', 'emergency_contact_relation', 'last_education_level', 'bank_name', 'bank_account_number', 'ptkp_status', 'photo',
])]
class Employee extends Model
{
    //
    use SoftDeletes;

    const BLOOD_GROUP = [
        'A' => 'A',
        'B' => 'B',
        'AB' => 'AB',
        'O' => 'O',
    ];

    const PTKP_STATUS = [
        'TK' => 'TK',
        'TK/0' => 'TK/0',
        'K/0' => 'K/0',
        'K/1' => 'K/1',
        'K/2' => 'K/2',
        'K/3' => 'K/3',
    ];

    protected $casts = [
        'religion' => Religion::class,
        'gender' => Gender::class,
        'status' => EmployeeStatus::class,
    ];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);

    }

    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    public function contracts(): HasMany
    {
        return $this->hasMany(Contract::class)->withTrashed();
    }

    public function salaryHistories(): HasMany
    {
        return $this->hasMany(EmployeeSalaryHistory::class);
    }

    protected function formatPhoneNumber(?string $value): ?string
    {
        if ($value === null || $value === '') {
            return $value;
        }

        $cleanValue = preg_replace('/[^0-9]/', '', $value);

        if (str_starts_with($cleanValue, '0')) {
            return '62'.substr($cleanValue, 1);
        }

        if ($cleanValue !== '' && ! str_starts_with($cleanValue, '62')) {
            return '62'.$cleanValue;
        }

        return $cleanValue;
    }

    protected function phone(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value): ?string => $this->formatPhoneNumber($value),
        );
    }

    protected function emergencyContactPhone(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value): ?string => $this->formatPhoneNumber($value),
        );
    }

    protected function fullName(): Attribute
    {
        return Attribute::make(
            set: fn (string $value) => Str::title(strtolower($value)),
        );
    }
}
