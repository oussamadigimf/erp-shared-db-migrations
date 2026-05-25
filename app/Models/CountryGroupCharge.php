<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class CountryGroupCharge extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'country_group_id',
        'parent_id',
        'category_id',
        'currency_id',
        'name',
        'description',
        'type',
        'audience',
        'price',
        'fees',
        'agent_fees',
        'discount',
        'year',
        'order',
        'unique_key',
        'tenant_id',
        'document_template',
    ];
}
