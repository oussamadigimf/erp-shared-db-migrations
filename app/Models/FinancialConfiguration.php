<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class FinancialConfiguration extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'default_official_fee_reference',
        'is_default_local_agent_required',
        'withholding_tax_rules',
        'VAT_treatment_rules',
        'default_billing_currency',
        'FX_conversion_logic_reference',
    ];
}
