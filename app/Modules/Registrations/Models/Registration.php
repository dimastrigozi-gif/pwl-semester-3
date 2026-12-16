<?php

namespace App\Modules\Registrations\Models;

use App\Modules\Authentication\Models\User;
use App\Modules\Teams\Models\Team;
use App\Modules\Tournaments\Models\Tournament;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    protected $fillable = [
        'tournament_id',
        'user_id',
        'team_id',
        'team_name',
        'captain_name',
        'game_id',
        'whatsapp',
        'payment_type',
        'account_detail',
        'amount',
        'status',
        'paid_at',
    ];

    protected $casts = [
        'amount' => 'integer',
        'paid_at' => 'datetime',
    ];

    public function tournament()
    {
        return $this->belongsTo(Tournament::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }
}
