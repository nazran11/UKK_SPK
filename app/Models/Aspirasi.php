<?php

namespace App\Models;

use App\Support\UrlGambar;
use Illuminate\Database\Eloquent\Model;

class Aspirasi extends Model
{
    protected $table = 'aspirasi';
    protected $primaryKey = 'idfeedback';

    protected $fillable = [
        'id_aspirasi',
        'idpelaporan',
        'idpetugas',
        'verified_by',
        'verified_at',
        'id_kategori',
        'status',
        'feedback',
        'rejection_reason',
        'progress',
        'progress_note',
        'resolution_note',
        'completed_at',
        'foto_sebelum',
        'foto_sesudah',
        'started_at',
    ];

    protected function casts(): array
    {
        return [
            'verified_at' => 'datetime',
            'completed_at' => 'datetime',
            'started_at' => 'datetime',
        ];
    }

    public function getFotoSebelumUrlAttribute(): ?string
    {
        return $this->urlLama($this->foto_sebelum);
    }

    public function getFotoSesudahUrlAttribute(): ?string
    {
        return $this->urlLama($this->foto_sesudah);
    }

    private function urlLama(?string $value): ?string
    {
        if (!$value) {
            return null;
        }

        return filter_var($value, FILTER_VALIDATE_URL)
            ? UrlGambar::lampiran(null, $value)
            : UrlGambar::lampiran($value, null);
    }

    public function inputAspirasi()
    {
        return $this->belongsTo(InputAspirasi::class, 'idpelaporan', 'idPelaporan');
    }

    public function petugas()
    {
        return $this->belongsTo(Petugas::class, 'idpetugas', 'idpetugas');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'idkategori');
    }

    public function lampiran()
    {
        return $this->hasMany(LampiranPenanganan::class, 'id_penanganan', 'idfeedback');
    }
}
