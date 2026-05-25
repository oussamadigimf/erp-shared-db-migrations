<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class Language extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'language_code',
        'writing_direction',
        'default_email_templates_per_language',
        'default_document_templates_per_language',
        'client_preferred_language',
        'authority_language_per_country',
    ];
}
