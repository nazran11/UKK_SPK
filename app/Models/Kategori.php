<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategori';
    protected $primaryKey = 'idkategori';

    protected $fillable = [
        'kode_kategori',
        'ket_kategori',
        'deskripsi',
        'status',
    ];

    public function sarana()
    {
        return $this->hasMany(\App\Models\Sarana::class, 'idkategori', 'idkategori');
    }
}
