<?php

namespace App\Models;

use App\Support\UrlGambar;
use Illuminate\Database\Eloquent\Model;

class LampiranPengaduan extends Model
{
    protected $table = 'lampiran_pengaduan';
    protected $primaryKey = 'id_lampiran';
    public const CREATED_AT = 'dibuat_pada';
    public const UPDATED_AT = 'diperbarui_pada';

    protected $fillable = [
        'id_pengaduan',
        'jalur_file',
        'alamat_url',
        'nama_file',
        'jenis_file',
        'ukuran_file',
        'keterangan',
    ];

    public function pengaduan()
    {
        return $this->belongsTo(InputAspirasi::class, 'id_pengaduan', 'idPelaporan');
    }

    public function getUrlTampilanAttribute(): ?string
    {
        return UrlGambar::lampiran($this->jalur_file, $this->alamat_url);
    }
}