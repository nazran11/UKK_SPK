<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Petugas extends Model
{
    protected $table = 'admin';
    protected $primaryKey = 'idpetugas';

    protected $fillable = [
        'nama',
        'telepon',
        'username',
        'password',
        'hak',
        'id_user',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
