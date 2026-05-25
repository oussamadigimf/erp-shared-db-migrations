<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class OperationalSetting extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'default_handling_branch',
        'default_internal_SLA',
        'required_document_checklist_template',
        'compliance_alerts',
    ];
}
