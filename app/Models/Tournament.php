<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// model turnamen, masih sederhana
class Tournament extends Model
{
    // field yang boleh diisi dari form
    protected $fillable = [
        'title',
        'description',
        'custom_banner_description',
        'custom_banner_reference',
        'game',
        'game_mode',
        'bracket_format',
        'package',
        'quota',
        'price',
        'platform_fee',
        'start_date',
        'pool_prize',
        'payment_method',
        'payment_account',
        'status',
        'verified_by',
        'verified_at',
        'bracket_generated_at',
    ];

    // biar angka quota, price, dan pool prize jadi integer
    protected $casts = [
        'quota' => 'integer',
        'price' => 'integer',
        'platform_fee' => 'integer',
        'pool_prize' => 'integer',
        'start_date' => 'date',
        'verified_at' => 'datetime',
        'bracket_generated_at' => 'datetime',
    ];

    public function teams()
    {
        return $this->hasMany(Team::class);
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function paidRegistrations()
    {
        return $this->hasMany(Registration::class)->where('status', 'paid');
    }

    public function matches()
    {
        return $this->hasMany(TournamentMatch::class);
    }

    public function escrowTransactions()
    {
        return $this->hasMany(EscrowTransaction::class);
    }
}
