<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class CountryGroup extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'tenant_id',
    ];

    public function countries()
    {
        return $this->belongsToMany(Country::class, 'country_country_group');
    }
}
