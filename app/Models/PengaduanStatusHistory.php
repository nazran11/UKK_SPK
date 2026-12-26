<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengaduanStatusHistory extends Model
{
    protected $table = 'pengaduan_status_history';
    protected $primaryKey = 'id_history';

    protected $fillable = [
        'idpelaporan',
        'id_user',
        'aktivitas',
        'status_sebelum',
        'status_sesudah',
        'keterangan',
    ];

    public function report()
    {
        return $this->belongsTo(InputAspirasi::class, 'idpelaporan', 'idPelaporan');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
