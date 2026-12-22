<?php

namespace App\Modules\Payments\Models;

use App\Modules\Registrations\Models\Registration;
use App\Modules\Tournaments\Models\Tournament;
use Illuminate\Database\Eloquent\Model;
//data aktivitas data nya dari tabel escrow transaction

class EscrowTransaction extends Model
{
    protected $fillable = [ //Daftar kolom yang diizinkan untuk diisi menggunakan mass assignment.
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
        'amount' => 'integer', // Nominal diperlakukan sebagai bilangan bulat.
        'processed_at' => 'datetime', // Waktu pemrosesan diperlakukan sebagai tanggal dan waktu.
    ];

    public function tournament() // Mendefinisikan relasi antara transaksi escrow dan turnamen.
    {
        return $this->belongsTo(Tournament::class);
    }
    // registration
    public function registration()
    {
        return $this->belongsTo(Registration::class);
    }
}
   //Artinya satu turnamen dapat mempunyai banyak pendaftaran.