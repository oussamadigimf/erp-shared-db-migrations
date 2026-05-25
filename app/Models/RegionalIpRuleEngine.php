<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class RegionalIpRuleEngine extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'deadline_calculation_logic',
        'opposition_deadline_formula',
        'renewal_reminder_cycles',
        'watch_alert_logic',
        'mandatory_local_agent_rule',
        'automatic_service_requirement_generation',
    ];
}
