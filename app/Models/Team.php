<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $fillable = ['tournament_id', 'name', 'captain_name', 'captain_game_id', 'members', 'status', 'seed'];

    protected $casts = [
        'members' => 'array',
    ];

    public function tournament()
    {
        return $this->belongsTo(Tournament::class);
    }

    public function registration()
    {
        return $this->hasOne(Registration::class);
    }
}
