<?php

namespace App\Modules\Notifications\Models;

use App\Modules\Authentication\Models\User;
use Illuminate\Database\Eloquent\Model;

class AppNotification extends Model
{
    protected $fillable = ['user_id', 'title', 'message', 'read_at', 'audience', 'recipient_email', 'tournament_id'];

    protected $casts = [
        'read_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
