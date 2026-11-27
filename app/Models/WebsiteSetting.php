<?php

namespace App\Models;

use App\Enums\Timezone;
use App\Enums\WeekStartDay;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'company_name', 'company_address', 'company_email', 
    'company_phone', 'timezone', 'week_start_day', 'logo',
    ])]


class WebsiteSetting extends Model
{
    protected $casts = [
        'timezone' => Timezone::class,
        'week_start_day' => WeekStartDay::class,
    ];
}
