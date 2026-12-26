<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lokasi extends Model
{
    protected $table = 'lokasi';
    protected $primaryKey = 'id_lokasi';

    protected $fillable = [
        'kode_lokasi',
        'nama_lokasi',
        'jenis_lokasi',
        'parent_id',
        'keterangan',
        'status',
    ];

    public function parent()
    {
        return $this->belongsTo(Lokasi::class, 'parent_id', 'id_lokasi');
    }

    public function children()
    {
        return $this->hasMany(Lokasi::class, 'parent_id', 'id_lokasi');
    }

    public function sarana()
    {
        return $this->hasMany(\App\Models\Sarana::class, 'id_lokasi', 'id_lokasi');
    }
}
