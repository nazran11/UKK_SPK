<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('input_aspirasi')) {
            Schema::table('input_aspirasi', function (Blueprint $table) {
                if (!Schema::hasColumn('input_aspirasi', 'nomor_pengaduan')) {
                    $table->string('nomor_pengaduan', 30)->nullable()->unique()->after('idPelaporan');
                }
                if (!Schema::hasColumn('input_aspirasi', 'judul')) {
                    $table->string('judul')->nullable()->after('Lokasi');
                }
                if (!Schema::hasColumn('input_aspirasi', 'foto_bukti')) {
                    $table->string('foto_bukti')->nullable()->after('Ket');
                }
            });
        }

        if (Schema::hasTable('aspirasi')) {
            Schema::table('aspirasi', function (Blueprint $table) {
                if (!Schema::hasColumn('aspirasi', 'verified_by')) {
                    $table->unsignedBigInteger('verified_by')->nullable()->after('idpetugas');
                }
                if (!Schema::hasColumn('aspirasi', 'verified_at')) {
                    $table->timestamp('verified_at')->nullable()->after('verified_by');
                }
                if (!Schema::hasColumn('aspirasi', 'rejection_reason')) {
                    $table->text('rejection_reason')->nullable()->after('feedback');
                }
                if (!Schema::hasColumn('aspirasi', 'progress')) {
                    $table->unsignedTinyInteger('progress')->default(0)->after('rejection_reason');
                }
                if (!Schema::hasColumn('aspirasi', 'progress_note')) {
                    $table->text('progress_note')->nullable()->after('progress');
                }
                if (!Schema::hasColumn('aspirasi', 'resolution_note')) {
                    $table->text('resolution_note')->nullable()->after('progress_note');
                }
                if (!Schema::hasColumn('aspirasi', 'completed_at')) {
                    $table->timestamp('completed_at')->nullable()->after('resolution_note');
                }
                if (!Schema::hasColumn('aspirasi', 'foto_sebelum')) {
                    $table->string('foto_sebelum')->nullable()->after('completed_at');
                }
                if (!Schema::hasColumn('aspirasi', 'foto_sesudah')) {
                    $table->string('foto_sesudah')->nullable()->after('foto_sebelum');
                }
                if (!Schema::hasColumn('aspirasi', 'started_at')) {
                    $table->timestamp('started_at')->nullable()->after('foto_sesudah');
                }
            });
        }

        if (!Schema::hasTable('pengaduan_status_history')) {
            Schema::create('pengaduan_status_history', function (Blueprint $table) {
                $table->bigIncrements('id_history');
                $table->unsignedBigInteger('idpelaporan');
                $table->unsignedBigInteger('id_user')->nullable();
                $table->string('aktivitas');
                $table->string('status_sebelum', 50)->nullable();
                $table->string('status_sesudah', 50)->nullable();
                $table->text('keterangan')->nullable();
                $table->timestamps();

                $table->foreign('idpelaporan')->references('idPelaporan')->on('input_aspirasi')->cascadeOnDelete();
                $table->foreign('id_user')->references('id_user')->on('users')->nullOnDelete();
            });
        }

        if (!Schema::hasTable('pengaduan_conversations')) {
            Schema::create('pengaduan_conversations', function (Blueprint $table) {
                $table->bigIncrements('id_conversation');
                $table->unsignedBigInteger('idpelaporan')->unique();
                $table->timestamps();

                $table->foreign('idpelaporan')->references('idPelaporan')->on('input_aspirasi')->cascadeOnDelete();
            });
        }

        if (!Schema::hasTable('pengaduan_messages')) {
            Schema::create('pengaduan_messages', function (Blueprint $table) {
                $table->bigIncrements('id_message');
                $table->unsignedBigInteger('id_conversation');
                $table->unsignedBigInteger('id_user');
                $table->text('pesan');
                $table->timestamp('dibaca_at')->nullable();
                $table->timestamps();

                $table->foreign('id_conversation')->references('id_conversation')->on('pengaduan_conversations')->cascadeOnDelete();
                $table->foreign('id_user')->references('id_user')->on('users')->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaduan_messages');
        Schema::dropIfExists('pengaduan_conversations');
        Schema::dropIfExists('pengaduan_status_history');
    }
};
