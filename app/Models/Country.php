<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class Country extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'status',
        'vat',
        'applicable',
        'code_iso2',
        'code_iso3',
        'postal_code',
        'location',
        'currency_id',
        'country_local_name',
        'country_arabic_name',
        'default_language',
        'timezone',
        'region',
    ];

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

    public function groups()
    {
        return $this->belongsToMany(CountryGroup::class, 'country_country_group');
    }

    public function addresses()
    {
        return $this->morphMany(Address::class, 'addressable');
    }
}
