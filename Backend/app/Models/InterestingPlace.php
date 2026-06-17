<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Trek;
use App\Models\PlaceType;


class InterestingPlace extends Model
{
    protected $fillable = [
        'name',
        'gps',
        'place_type_id'
    ];

    // Campos inmodificables
    protected $guarded = [
        'id'
    ];

    public function treks()
    {
        return $this->belongsToMany(Trek::class)->withPivot('order');
    }

    public function placeType()
    {
        return $this->belongsTo(PlaceType::class);
    }
}
