<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('users') && !Schema::hasColumn('users', 'nama')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('nama')->nullable()->after('id_user');
            });
        }

        if (Schema::hasTable('users')) {
            DB::table('users')->where('role', 'pelapor')->update(['role' => 'siswa']);
        }

        if (!Schema::hasTable('admin')) {
            Schema::create('admin', function (Blueprint $table) {
                $table->bigIncrements('idpetugas');
                $table->string('nama');
                $table->string('telepon')->nullable();
                $table->string('username')->unique();
                $table->string('password');
                $table->string('hak', 100)->nullable();
                $table->unsignedBigInteger('id_user')->nullable()->unique();
                $table->string('status', 20)->default('aktif');
                $table->timestamps();

                $table->foreign('id_user')->references('id_user')->on('users')->nullOnDelete();
            });
        } elseif (Schema::hasTable('admin')) {
            Schema::table('admin', function (Blueprint $table) {
                if (!Schema::hasColumn('admin', 'id_user')) {
                    $table->unsignedBigInteger('id_user')->nullable()->unique();
                    $table->foreign('id_user')->references('id_user')->on('users')->nullOnDelete();
                }
                if (!Schema::hasColumn('admin', 'status')) {
                    $table->string('status', 20)->default('aktif');
                }
            });
        }

        if (!Schema::hasTable('siswa')) {
            Schema::create('siswa', function (Blueprint $table) {
                $table->string('nis', 30)->primary();
                $table->string('nama');
                $table->string('telepon')->nullable();
                $table->date('tgllahir')->nullable();
                $table->string('kelas', 50)->nullable();
                $table->string('password')->nullable();
                $table->unsignedBigInteger('id_user')->nullable()->unique();
                $table->string('status', 20)->default('aktif');
                $table->timestamps();

                $table->foreign('id_user')->references('id_user')->on('users')->nullOnDelete();
            });
        } elseif (Schema::hasTable('siswa')) {
            Schema::table('siswa', function (Blueprint $table) {
                if (!Schema::hasColumn('siswa', 'id_user')) {
                    $table->unsignedBigInteger('id_user')->nullable()->unique();
                    $table->foreign('id_user')->references('id_user')->on('users')->nullOnDelete();
                }
                if (!Schema::hasColumn('siswa', 'status')) {
                    $table->string('status', 20)->default('aktif');
                }
            });
        }

        if (!Schema::hasTable('kategori')) {
            Schema::create('kategori', function (Blueprint $table) {
                $table->bigIncrements('idkategori');
                $table->string('kode_kategori', 50)->nullable()->unique();
                $table->string('ket_kategori');
                $table->text('deskripsi')->nullable();
                $table->string('status', 20)->default('aktif');
                $table->timestamps();
            });
        } elseif (Schema::hasTable('kategori')) {
            Schema::table('kategori', function (Blueprint $table) {
                if (!Schema::hasColumn('kategori', 'kode_kategori')) {
                    $table->string('kode_kategori', 50)->nullable()->unique();
                }
                if (!Schema::hasColumn('kategori', 'deskripsi')) {
                    $table->text('deskripsi')->nullable();
                }
                if (!Schema::hasColumn('kategori', 'status')) {
                    $table->string('status', 20)->default('aktif');
                }
                if (!Schema::hasColumn('kategori', 'created_at')) {
                    $table->timestamps();
                }
            });
        }

        if (!Schema::hasTable('lokasi')) {
            Schema::create('lokasi', function (Blueprint $table) {
                $table->bigIncrements('id_lokasi');
                $table->string('kode_lokasi', 50)->unique();
                $table->string('nama_lokasi');
                $table->string('jenis_lokasi', 50);
                $table->unsignedBigInteger('parent_id')->nullable();
                $table->text('keterangan')->nullable();
                $table->string('status', 20)->default('aktif');
                $table->timestamps();

                $table->foreign('parent_id')->references('id_lokasi')->on('lokasi')->nullOnDelete();
            });
        }

        if (!Schema::hasTable('sarana')) {
            Schema::create('sarana', function (Blueprint $table) {
                $table->bigIncrements('id_sarana');
                $table->string('kode_sarana', 50)->unique();
                $table->string('nama_sarana');
                $table->unsignedBigInteger('idkategori');
                $table->unsignedBigInteger('id_lokasi');
                $table->unsignedInteger('jumlah')->default(1);
                $table->string('kondisi', 50)->default('baik');
                $table->text('deskripsi')->nullable();
                $table->string('status', 20)->default('aktif');
                $table->timestamps();

                $table->foreign('idkategori')->references('idkategori')->on('kategori')->restrictOnDelete();
                $table->foreign('id_lokasi')->references('id_lokasi')->on('lokasi')->restrictOnDelete();
            });
        }

        if (!Schema::hasTable('input_aspirasi')) {
            Schema::create('input_aspirasi', function (Blueprint $table) {
                $table->bigIncrements('idPelaporan');
                $table->string('nis', 30);
                $table->unsignedBigInteger('id_Kategori');
                $table->string('Lokasi');
                $table->text('Ket');
                $table->timestamps();

                $table->foreign('nis')->references('nis')->on('siswa')->restrictOnDelete();
                $table->foreign('id_Kategori')->references('idkategori')->on('kategori')->restrictOnDelete();
            });
        }

        if (!Schema::hasTable('aspirasi')) {
            Schema::create('aspirasi', function (Blueprint $table) {
                $table->bigIncrements('idfeedback');
                $table->unsignedBigInteger('id_aspirasi')->nullable()->unique();
                $table->unsignedBigInteger('idpelaporan');
                $table->unsignedBigInteger('idpetugas')->nullable();
                $table->unsignedBigInteger('id_kategori')->nullable();
                $table->string('status', 50)->default('baru');
                $table->text('feedback')->nullable();
                $table->timestamps();

                $table->foreign('idpelaporan')->references('idPelaporan')->on('input_aspirasi')->cascadeOnDelete();
                $table->foreign('idpetugas')->references('idpetugas')->on('admin')->nullOnDelete();
                $table->foreign('id_kategori')->references('idkategori')->on('kategori')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
       
        if (Schema::hasTable('users') && Schema::hasColumn('users', 'nama')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('nama');
            });
        }

        // Keep siswa role data; downgrade should not invent or reintroduce pelapor.
    }
};
