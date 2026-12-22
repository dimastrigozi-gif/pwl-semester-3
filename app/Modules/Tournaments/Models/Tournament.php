<?php

namespace App\Modules\Tournaments\Models;

use App\Modules\Matches\Models\TournamentMatch;
use App\Modules\Payments\Models\EscrowTransaction;
use App\Modules\Registrations\Models\Registration;
use App\Modules\Teams\Models\Team;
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
        'organizer_id',
        'organizer_name',
        'organizer_email',
        'is_spotlight',
        'prize_1',
        'prize_2',
        'prize_mvp',
        'commission',
        'payout_account_type',
        'payout_account_number',
        'brochure_description',
        'design_reference_uri',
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
        'is_spotlight' => 'boolean',
        'prize_1' => 'integer',
        'prize_2' => 'integer',
        'prize_mvp' => 'integer',
        'commission' => 'integer',
    ];

    public function teams() //satu data pada tabel team dimiliki oleh banyak data di tabel lain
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
