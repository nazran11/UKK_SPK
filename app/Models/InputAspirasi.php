<?php

namespace App\Models;

use App\Support\UrlGambar;
use App\Models\Lokasi;
use App\Models\Sarana;
use Illuminate\Database\Eloquent\Model;

class InputAspirasi extends Model
{
    protected $table = 'input_aspirasi';
    protected $primaryKey = 'idPelaporan';

    protected $fillable = [
        'nomor_pengaduan',
        'nis',
        'id_Kategori',
        'Lokasi',
        'id_lokasi',
        'id_sarana',
        'judul',
        'Ket',
        'foto_bukti',
    ];

    public function getFotoBuktiUrlAttribute(): ?string
    {
        $value = $this->foto_bukti;
        if (!$value) {
            return null;
        }

        return filter_var($value, FILTER_VALIDATE_URL)
            ? UrlGambar::lampiran(null, $value)
            : UrlGambar::lampiran($value, null);
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'nis', 'nis');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_Kategori', 'idkategori');
    }

    public function lokasiRelation()
    {
        return $this->belongsTo(Lokasi::class, 'id_lokasi', 'id_lokasi');
    }

    public function sarana()
    {
        return $this->belongsTo(Sarana::class, 'id_sarana', 'id_sarana');
    }

    public function aspirasi()
    {
        return $this->hasOne(\App\Models\Aspirasi::class, 'idpelaporan', 'idPelaporan');
    }

    public function history()
    {
        return $this->hasMany(PengaduanStatusHistory::class, 'idpelaporan', 'idPelaporan');
    }

    public function conversation()
    {
        return $this->hasOne(PengaduanConversation::class, 'idpelaporan', 'idPelaporan');
    }

    public function lampiran()
    {
        return $this->hasMany(LampiranPengaduan::class, 'id_pengaduan', 'idPelaporan');
    }
}
