<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'period_name',
    'month',
    'year',
    'mandatory_amount',
])]
class CashPeriod extends Model
{
    public function cashPayments(): HasMany
    {
        return $this->hasMany(CashPayment::class, 'cash_period_id');
    }
}
