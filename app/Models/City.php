<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class City extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'city_id',
        'city_name',
        'country_id',
        'timezone_override',
        'court_jurisdiction_reference',
        'branch_presence',
        'address_formatting_rule',
        'public_holiday_calendar_reference',
        'city_code',
        'status',
    ];

    public function country()
    {
        return $this->belongsTo(Country::class);
    }
}
