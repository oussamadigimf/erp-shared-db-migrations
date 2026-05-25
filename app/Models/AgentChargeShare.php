<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class AgentChargeShare extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'agent_id',
        'charge_share_id',
        'token',
        'status',
        'exchange_rate',
        'discount',
        'vat',
        'currency_id',
        'country_id',
        'opened_at',
        'submitted_at',
    ];

    protected $casts = [
        'opened_at' => 'datetime',
        'submitted_at' => 'datetime',
    ];

    public function chargeShare()
    {
        return $this->belongsTo(ChargeShare::class);
    }

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }
}
