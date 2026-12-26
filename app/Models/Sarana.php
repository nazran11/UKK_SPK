<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sarana extends Model
{
    protected $table = 'sarana';
    protected $primaryKey = 'id_sarana';

    protected $fillable = [
        'kode_sarana',
        'nama_sarana',
        'idkategori',
        'id_lokasi',
        'jumlah',
        'kondisi',
        'deskripsi',
        'status',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'idkategori', 'idkategori');
    }

    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class, 'id_lokasi', 'id_lokasi');
    }
}
