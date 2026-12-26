<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('users')) {
            return;
        }

        if (!Schema::hasColumn('users', 'avatar')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('avatar')->nullable();
            });
        }

        if (Schema::hasColumn('users', 'foto_profil')) {
            DB::table('users')
                ->whereNull('avatar')
                ->whereNotNull('foto_profil')
                ->orderBy('id_user')
                ->chunkById(100, function ($users) {
                    foreach ($users as $user) {
                        $path = trim(str_replace('\\', '/', $user->foto_profil), '/');
                        if (!$path || filter_var($path, FILTER_VALIDATE_URL)) {
                            continue;
                        }

                        if (str_starts_with($path, 'storage/')) {
                            $path = substr($path, strlen('storage/'));
                        }

                        DB::table('users')
                            ->where('id_user', $user->id_user)
                            ->whereNull('avatar')
                            ->update(['avatar' => $path]);
                    }
                }, 'id_user');

            $legacyPhotoConflict = DB::table('users')
                ->whereNotNull('foto_profil')
                ->where(function ($query) {
                    $query->whereNull('avatar')->orWhereColumn('foto_profil', '<>', 'avatar');
                })
                ->exists();

            if (!$legacyPhotoConflict) {
                Schema::table('users', function (Blueprint $table) {
                    $table->dropColumn('foto_profil');
                });
            }
        }

        if (Schema::hasColumn('users', 'url_foto_profil')
            && !DB::table('users')->whereNotNull('url_foto_profil')->exists()) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('url_foto_profil');
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('users') || !Schema::hasColumn('users', 'avatar')) {
            return;
        }

        if (!Schema::hasColumn('users', 'foto_profil')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('foto_profil')->nullable();
            });
        }

        DB::table('users')
            ->whereNull('foto_profil')
            ->whereNotNull('avatar')
            ->update(['foto_profil' => DB::raw('avatar')]);

        if (DB::table('users')
            ->whereNotNull('avatar')
            ->where(function ($query) {
                $query->whereNull('foto_profil')->orWhereColumn('foto_profil', '<>', 'avatar');
            })
            ->exists()) {
            throw new RuntimeException('Avatar data cannot be rolled back without losing profile image data.');
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('avatar');
        });

        if (!Schema::hasColumn('users', 'url_foto_profil')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('url_foto_profil', 2048)->nullable();
            });
        }
    }
};