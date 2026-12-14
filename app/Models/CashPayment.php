<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'student_id',
    'cash_period_id',
    'user_id',
    'payment_date',
    'paid_amount',
    'status',
    'notes',
])]
class CashPayment extends Model
{
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function cashPeriod(): BelongsTo
    {
        return $this->belongsTo(CashPeriod::class, 'cash_period_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
