<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['code', 'name', 'start_time', 'end_time', 'is_cross_day', 'late_tolerance_minutes', 'early_leave_tolerance_minutes', 'grace_period_after_end', 'break_duration_minutes', 'min_overtime_minutes', 'max_overtime_minutes', 'is_flexible', 'is_active'])]
class Shift extends Model
{
    use SoftDeletes;
}
