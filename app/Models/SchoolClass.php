<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
])]
class SchoolClass extends Model
{
    protected $table = 'classes';

    public function students(): HasMany
    {
        return $this->hasMany(Student::class, 'class_id');
    }
}
