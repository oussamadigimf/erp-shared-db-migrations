<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChargeDiscount extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'charge_id',
        'amount',
        'tenant_id',
    ];

    public function charge()
    {
        return $this->belongsTo(Charge::class);
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}
