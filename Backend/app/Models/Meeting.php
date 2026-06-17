<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Comment;
use App\Models\Trek;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Meeting extends Model
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'appDateIni',
        'appDateEnd',
        'day',
        'time',
        'user_id',
        'trek_id',
    ];

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    public function trek()
    {
        return $this->belongsTo(Trek::class);
    }

    public function calculaMitjana()
    {
        return $this->hasMany(Comment::class)->where('status', 'y')->avg('score');
    }
}