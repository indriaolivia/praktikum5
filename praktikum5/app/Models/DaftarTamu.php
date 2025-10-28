<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DaftarTamu extends Model
{
    protected $table = 'daftartamu';

    protected $fillable = [
        'nomor_tamu',
        'nomor_kamar',
        'tanggal_checkin',
        'tanggal_checkout',
        'status_pembayaran'
    ];
}
