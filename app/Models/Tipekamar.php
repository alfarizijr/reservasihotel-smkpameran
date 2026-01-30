<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tipekamar extends Model
{
    use HasFactory;

    protected $table = 'tipekamar';
    protected $fillable = [
        'nama_tipe',
        'foto',
        'harga',
        'fasilitas',
        'jml_kamar',
    ];

    public function reservasi()
{
    return $this->hasMany(Reservasi::class);
}

    
}
