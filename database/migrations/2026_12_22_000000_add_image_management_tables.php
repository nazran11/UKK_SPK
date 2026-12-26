<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (!Schema::hasColumn('users', 'foto_profil')) {
                    $table->string('foto_profil')->nullable();
                }
                if (!Schema::hasColumn('users', 'url_foto_profil')) {
                    $table->string('url_foto_profil', 2048)->nullable();
                }
            });
        }

        if (!Schema::hasTable('lampiran_pengaduan') && Schema::hasTable('input_aspirasi')) {
            Schema::create('lampiran_pengaduan', function (Blueprint $table) {
                $table->bigIncrements('id_lampiran');
                $table->foreignId('id_pengaduan')->constrained('input_aspirasi', 'idPelaporan')->cascadeOnDelete();
                $table->string('jalur_file')->nullable();
                $table->string('alamat_url', 2048)->nullable();
                $table->string('nama_file');
                $table->string('jenis_file', 100);
                $table->unsignedBigInteger('ukuran_file')->default(0);
                $table->string('keterangan')->nullable();
                $table->timestamp('dibuat_pada')->nullable();
                $table->timestamp('diperbarui_pada')->nullable();

                $table->index(['id_pengaduan', 'dibuat_pada']);
            });
        }

        if (!Schema::hasTable('lampiran_penanganan') && Schema::hasTable('aspirasi')) {
            Schema::create('lampiran_penanganan', function (Blueprint $table) {
                $table->bigIncrements('id_lampiran_penanganan');
                $table->foreignId('id_penanganan')->constrained('aspirasi', 'idfeedback')->cascadeOnDelete();
                $table->string('jalur_file')->nullable();
                $table->string('alamat_url', 2048)->nullable();
                $table->string('nama_file');
                $table->string('jenis_file', 100);
                $table->unsignedBigInteger('ukuran_file')->default(0);
                $table->string('tahap', 30);
                $table->string('keterangan')->nullable();
                $table->timestamp('dibuat_pada')->nullable();
                $table->timestamp('diperbarui_pada')->nullable();

                $table->index(['id_penanganan', 'tahap']);
            });
        }

        if (Schema::hasTable('lampiran_pengaduan') && Schema::hasTable('input_aspirasi') && Schema::hasColumn('input_aspirasi', 'foto_bukti')) {
            DB::table('input_aspirasi')
                ->whereNotNull('foto_bukti')
                ->orderBy('idPelaporan')
                ->chunkById(100, function ($pengaduan) {
                    foreach ($pengaduan as $baris) {
                        $this->salinLampiran('lampiran_pengaduan', 'id_pengaduan', $baris->idPelaporan, $baris->foto_bukti, 'Foto bukti pengaduan', null, $baris->created_at);
                    }
                }, 'idPelaporan');
        }

        if (Schema::hasTable('lampiran_penanganan') && Schema::hasTable('aspirasi')) {
            DB::table('aspirasi')
                ->where(function ($query) {
                    if (Schema::hasColumn('aspirasi', 'foto_sebelum')) {
                        $query->whereNotNull('foto_sebelum');
                    }
                    if (Schema::hasColumn('aspirasi', 'foto_sesudah')) {
                        $method = Schema::hasColumn('aspirasi', 'foto_sebelum') ? 'orWhereNotNull' : 'whereNotNull';
                        $query->{$method}('foto_sesudah');
                    }
                })
                ->orderBy('idfeedback')
                ->chunkById(100, function ($penanganan) {
                    foreach ($penanganan as $baris) {
                        if (!empty($baris->foto_sebelum)) {
                            $this->salinLampiran('lampiran_penanganan', 'id_penanganan', $baris->idfeedback, $baris->foto_sebelum, 'Dokumentasi foto sebelum penanganan', 'sebelum', $baris->created_at);
                        }
                        if (!empty($baris->foto_sesudah)) {
                            $this->salinLampiran('lampiran_penanganan', 'id_penanganan', $baris->idfeedback, $baris->foto_sesudah, 'Dokumentasi setelah penanganan', 'sesudah', $baris->created_at);
                        }
                    }
                }, 'idfeedback');
        }
    }

    private function salinLampiran(string $tabel, string $kolomRelasi, int $idRelasi, ?string $nilaiLama, string $keterangan, ?string $tahap, ?string $waktu): void
    {
        if (!$nilaiLama) {
            return;
        }

        $alamat = filter_var($nilaiLama, FILTER_VALIDATE_URL) ? $nilaiLama : null;
        $skema = $alamat ? strtolower((string) parse_url($alamat, PHP_URL_SCHEME)) : null;
        if ($alamat && !in_array($skema, ['http', 'https'], true)) {
            $alamat = null;
        }

        $jalur = $alamat ? null : ltrim(str_replace('\\', '/', $nilaiLama), '/');
        if ($jalur && str_starts_with($jalur, 'storage/')) {
            $jalur = substr($jalur, strlen('storage/'));
        }
        if ($jalur && in_array('..', explode('/', $jalur), true)) {
            return;
        }

        $namaFile = basename($alamat ?: $jalur);
        $ekstensi = strtolower(pathinfo(parse_url($namaFile, PHP_URL_PATH) ?: $namaFile, PATHINFO_EXTENSION));
        $jenisFile = match ($ekstensi) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            default => 'application/octet-stream',
        };
        $ukuranFile = 0;

        if ($jalur) {
            $disk = Storage::disk('public');
            if ($disk->exists($jalur)) {
                $ukuranFile = (int) $disk->size($jalur);
                $jenisFile = $disk->mimeType($jalur) ?: $jenisFile;
            }
        }

        $kunci = [$kolomRelasi => $idRelasi];
        if ($tahap !== null) {
            $kunci['tahap'] = $tahap;
        }
        $kunci[$alamat ? 'alamat_url' : 'jalur_file'] = $alamat ?: $jalur;

        DB::table($tabel)->updateOrInsert($kunci, [
            'nama_file' => $namaFile ?: 'lampiran',
            'jenis_file' => $jenisFile,
            'ukuran_file' => $ukuranFile,
            'keterangan' => $keterangan,
            'dibuat_pada' => $waktu ?: now(),
            'diperbarui_pada' => now(),
        ]);
    }

    public function down(): void
    {
    }
};