<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class ChargeShareItem extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'charge_share_id',
        'charge_id',
        'name',
        'description',
        'fees',
        'agent_fees',
        'order',
    ];

    public function chargeShare()
    {
        return $this->belongsTo(ChargeShare::class);
    }
}
