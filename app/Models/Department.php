<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

#[Fillable(['name', 'code'])]

class Department extends Model
{
    use HasTranslations;
    public $translatable = ['name'];
    public function employees(): HasMany 
    {
        return $this->hasMany(Employee::class);
    }
}
