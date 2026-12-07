<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengiriman extends Model
{
    use HasFactory;

    protected $table = 'tb_pengiriman';

    protected $fillable = [
        'no_resi',
        'pengirim',
        'tujuan',
        'id_jalur',
        'status',
        'tanggal',
    ];

    // Relasi ke Jalur (many-to-one)
    public function jalur()
    {
        return $this->belongsTo(Jalur::class, 'id_jalur', 'id');
    }
}
