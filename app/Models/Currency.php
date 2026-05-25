<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
    protected $fillable = [
        'name',
        'currency_code',
        'currency_symbol',
        'decimal_precision',
        'base_currency_flag',
        'FX_rate_source',
        'FX_rate_effective_date',
        'historical_FX_storage',
        'rounding_rules',
        'system_must_lock_FX_rate_at',
        'quote_approval',
        'invoice_issuance',
        'payment_date',
        'rate',
        'status',
    ];

    public function countries()
    {
        return $this->hasMany(Country::class);
    }
}
