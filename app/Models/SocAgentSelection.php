<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class SocAgentSelection extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'charge_share_id',
        'country_id',
        'prefered_agent_id',
        'selected_agent_ids',
        'charges_cloned',
        'selected_by',
        'selected_at',
    ];

    protected $casts = [
        'selected_agent_ids' => 'array',
        'selected_at' => 'datetime',
        'charges_cloned' => 'boolean',
    ];

    public function chargeShare()
    {
        return $this->belongsTo(ChargeShare::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function preferredAgent()
    {
        return $this->belongsTo(User::class, 'prefered_agent_id');
    }

    public function selector()
    {
        return $this->belongsTo(User::class, 'selected_by');
    }
}
