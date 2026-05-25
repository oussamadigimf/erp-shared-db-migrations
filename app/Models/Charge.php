<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Charge extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'parent_id',
        'category_id',
        'country_id',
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
    ];

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function parent()
    {
        return $this->belongsTo(Charge::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Charge::class, 'parent_id');
    }
}
