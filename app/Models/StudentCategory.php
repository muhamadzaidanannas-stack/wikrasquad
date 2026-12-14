<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
])]
class StudentCategory extends Model
{
    public function students(): HasMany
    {
        return $this->hasMany(Student::class, 'student_category_id');
    }
}
