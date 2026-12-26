<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengaduanConversation extends Model
{
    protected $table = 'pengaduan_conversations';
    protected $primaryKey = 'id_conversation';

    protected $fillable = ['idpelaporan'];

    public function report()
    {
        return $this->belongsTo(InputAspirasi::class, 'idpelaporan', 'idPelaporan');
    }

    public function messages()
    {
        return $this->hasMany(PengaduanMessage::class, 'id_conversation', 'id_conversation')
            ->orderBy('created_at')
            ->orderBy('id_message');
    }
}
