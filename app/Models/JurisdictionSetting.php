<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class JurisdictionSetting extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'filing_system_type',
        'multi_class_filing_allowed',
        'opposition_period',
        'renewal_term',
        'renewal_grace_period',
        'publication_requirement',
        'substantive_examination_required',
        'official_filing_language',
        'power_of_attorney_required',
        'legalization_required',
        'priority_claim_rules',
        'use_requirement_rules',
        'recordal_requirements',
    ];
}
