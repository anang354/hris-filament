<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['hr_name', 'signatures', 'contract_template'])]
class ContractSetting extends Model
{
    //
    protected $casts = [
        'signatures' => 'array',
    ];
}
