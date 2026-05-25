<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServiceTemplate extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'unique_key',
        'timeframe',
        'requirements',
        'audience',
        'type',
        'category_id',
        'country_id',
        'imported_by',
        'tenant_id',
    ];

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function importer()
    {
        return $this->belongsTo(User::class, 'imported_by');
    }
}
