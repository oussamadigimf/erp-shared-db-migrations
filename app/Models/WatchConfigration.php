<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class WatchConfigration extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'is_watch_available',
        'official_publication_frequency',
        'opposition_publication_sequence',
        'register_search_availability',
    ];
}
