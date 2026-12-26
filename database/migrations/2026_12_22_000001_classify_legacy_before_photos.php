<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('lampiran_penanganan') || !Schema::hasTable('aspirasi')) {
            return;
        }

        DB::table('lampiran_penanganan')
            ->join('aspirasi', 'aspirasi.idfeedback', '=', 'lampiran_penanganan.id_penanganan')
            ->whereColumn('lampiran_penanganan.jalur_file', 'aspirasi.foto_sebelum')
            ->where('lampiran_penanganan.tahap', 'proses')
            ->update(['lampiran_penanganan.tahap' => 'sebelum']);
    }

    public function down(): void
    {
    }
};