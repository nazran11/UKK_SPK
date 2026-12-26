<?php

namespace App\Models;

use App\Support\UrlGambar;
use Illuminate\Database\Eloquent\Model;

class LampiranPenanganan extends Model
{
    protected $table = 'lampiran_penanganan';
    protected $primaryKey = 'id_lampiran_penanganan';
    public const CREATED_AT = 'dibuat_pada';
    public const UPDATED_AT = 'diperbarui_pada';

    protected $fillable = [
        'id_penanganan',
        'jalur_file',
        'alamat_url',
        'nama_file',
        'jenis_file',
        'ukuran_file',
        'tahap',
        'keterangan',
    ];

    public function penanganan()
    {
        return $this->belongsTo(Aspirasi::class, 'id_penanganan', 'idfeedback');
    }

    public function getUrlTampilanAttribute(): ?string
    {
        return UrlGambar::lampiran($this->jalur_file, $this->alamat_url);
    }
}