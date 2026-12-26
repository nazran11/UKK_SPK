<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengaduanMessage extends Model
{
    protected $table = 'pengaduan_messages';
    protected $primaryKey = 'id_message';

    protected $fillable = ['id_conversation', 'id_user', 'pesan', 'dibaca_at'];

    protected function casts(): array
    {
        return ['dibaca_at' => 'datetime'];
    }

    public function conversation()
    {
        return $this->belongsTo(PengaduanConversation::class, 'id_conversation', 'id_conversation');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
