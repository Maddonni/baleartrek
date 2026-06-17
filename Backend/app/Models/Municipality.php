<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Trek;
use App\Models\Zone;
use App\Models\Island;

class Municipality extends Model
{
    protected $fillable = [
        'name',
        'zone_id',
        'island_id'
    ];

    protected $guarded = [
        'id'
    ];

    public function treks()
    {
        return $this->hasMany(Trek::class);
    }

    public function zone()
    {
        return $this->belongsTo(Zone::class);
    }

    public function island()
    {
        return $this->belongsTo(Island::class);
    }
}
