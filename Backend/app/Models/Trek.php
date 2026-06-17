<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Meeting;
use App\Models\InterestingPlace;
use App\Models\Municipality;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Trek extends Model
{
    use HasFactory, Notifiable;

    protected $fillable = [
        "regNumber",
        "name",
        "municipality_id",
        "status",
        "totalScore",
        "countScore"
    ];

    protected $guarded = [
        'id'
    ];

    public function meetings()
    {
        return $this->hasMany(Meeting::class);
    }

    public function interestingPlaces()
    {
        return $this->belongsToMany(InterestingPlace::class)->withPivot('order');
    }

    public function municipality()
    {
        return $this->belongsTo(Municipality::class);
    }
}
