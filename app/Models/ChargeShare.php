<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class ChargeShare extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'status',
        'email_template_id',
        'charge_ids',
        'created_by',
    ];

    protected $casts = [
        'charge_ids' => 'array',
    ];

    public function items()
    {
        return $this->hasMany(ChargeShareItem::class);
    }

    public function agentShares()
    {
        return $this->hasMany(AgentChargeShare::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
