<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'session_name',
    'session_date',
    'time',
    'location',
])]
class TrainingSession extends Model
{
    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'training_session_id');
    }
}
