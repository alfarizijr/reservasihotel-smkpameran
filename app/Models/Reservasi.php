<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    use HasFactory;
    protected $table = 'reservasi';
    protected $fillable = [
        'user_id',
        'kamar_id',
        'nama_tamu',
        'nama_pemesan',
        'tgl_checkin',
        'tgl_checkout',
        'email',
        'nomor_hp',
        'jml_kamar',
        'lama_menginap',
        'total',
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function kamar()
{
    return $this->belongsTo(Tipekamar::class);
}
}
