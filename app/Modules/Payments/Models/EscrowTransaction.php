<?php

namespace App\Modules\Payments\Models;

use App\Modules\Registrations\Models\Registration;
use App\Modules\Tournaments\Models\Tournament;
use Illuminate\Database\Eloquent\Model;

class EscrowTransaction extends Model
{
    protected $fillable = [
        'tournament_id',
        'registration_id',
        'user_id',
        'type',
        'amount',
        'status',
        'description',
        'created_by',
        'processed_at',
        'reference',
        'method',
        'account_type',
        'account_number',
    ];

    protected $casts = [
        'amount' => 'integer',
        'processed_at' => 'datetime',
    ];

    public function tournament()
    {
        return $this->belongsTo(Tournament::class);
    }

    public function registration()
    {
        return $this->belongsTo(Registration::class);
    }
}
