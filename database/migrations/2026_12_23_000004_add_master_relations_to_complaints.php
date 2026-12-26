<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('input_aspirasi', function (Blueprint $table) {
            if (!Schema::hasColumn('input_aspirasi', 'id_lokasi')) {
                $table->unsignedBigInteger('id_lokasi')->nullable()->after('Lokasi');
            }
            if (!Schema::hasColumn('input_aspirasi', 'id_sarana')) {
                $table->unsignedBigInteger('id_sarana')->nullable()->after('id_lokasi');
            }
        });

        if (Schema::hasTable('lokasi') && Schema::hasColumn('input_aspirasi', 'id_lokasi')) {
            try {
                Schema::table('input_aspirasi', function (Blueprint $table) {
                    $table->foreign('id_lokasi')->references('id_lokasi')->on('lokasi')->nullOnDelete();
                });
            } catch (Throwable) {}
        }

        if (Schema::hasTable('sarana') && Schema::hasColumn('input_aspirasi', 'id_sarana')) {
            try {
                Schema::table('input_aspirasi', function (Blueprint $table) {
                    $table->foreign('id_sarana')->references('id_sarana')->on('sarana')->nullOnDelete();
                });
            } catch (Throwable) {}
        }
    }

    public function down(): void
    {
        Schema::table('input_aspirasi', function (Blueprint $table) {
            if (Schema::hasColumn('input_aspirasi', 'id_sarana')) {
                $table->dropForeign(['id_sarana']);
                $table->dropColumn('id_sarana');
            }
            if (Schema::hasColumn('input_aspirasi', 'id_lokasi')) {
                $table->dropForeign(['id_lokasi']);
                $table->dropColumn('id_lokasi');
            }
        });
    }
};
