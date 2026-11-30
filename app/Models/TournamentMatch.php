<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TournamentMatch extends Model
{
    protected $fillable = [
        'tournament_id',
        'bracket',
        'round',
        'match_number',
        'team1_id',
        'team2_id',
        'winner_id',
        'loser_id',
        'next_winner_match_id',
        'next_winner_slot',
        'next_loser_match_id',
        'next_loser_slot',
        'room_id',
        'room_password',
        'status',
        'played_at',
    ];

    protected $casts = [
        'round' => 'integer',
        'match_number' => 'integer',
        'next_winner_slot' => 'integer',
        'next_loser_slot' => 'integer',
        'played_at' => 'datetime',
    ];

    public function tournament()
    {
        return $this->belongsTo(Tournament::class);
    }

    public function team1()
    {
        return $this->belongsTo(Team::class, 'team1_id');
    }

    public function team2()
    {
        return $this->belongsTo(Team::class, 'team2_id');
    }

    public function winner()
    {
        return $this->belongsTo(Team::class, 'winner_id');
    }
}
