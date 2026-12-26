<?php

namespace Tests\Feature;

use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class StudentPetugasManagementTest extends TestCase
{
    private string $originalConnection;

    protected function setUp(): void
    {
        parent::setUp();

        $this->originalConnection = config('database.default');
        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);
        DB::purge('sqlite');
        DB::setDefaultConnection('sqlite');

        Schema::create('users', function (Blueprint $table) {
            $table->id('id_user');
            $table->string('nama')->nullable();
            $table->string('username')->unique();
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role', 20);
            $table->string('status', 20)->default('aktif');
            $table->timestamps();
        });

        Schema::create('log_activities', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->text('subject');
            $table->text('url')->nullable();
            $table->string('method', 20)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('agent')->nullable();
            $table->timestamps();
        });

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
        });
    }

    protected function tearDown(): void
    {
        DB::purge('sqlite');
        DB::setDefaultConnection($this->originalConnection);
        config(['database.default' => $this->originalConnection]);
        parent::tearDown();
    }

    public function test_petugas_can_create_student_and_linked_siswa_user(): void
    {
        $petugas = User::create([
            'nama' => 'Petugas Uji',
            'username' => 'petugas-uji',
            'email' => 'petugas-uji@example.test',
            'password' => Hash::make('Password123'),
            'role' => 'petugas',
            'status' => 'aktif',
        ]);

        $response = $this->actingAs($petugas)->post(route('petugas.data-siswa.store'), [
            'nis' => '77123456',
            'nama' => 'Siswa Baru',
            'kelas' => 'XI RPL 1',
            'telepon' => '08123456789',
            'email' => 'siswa-baru@example.test',
            'username' => 'siswa-baru',
            'password' => 'Password123',
            'status' => 'aktif',
        ]);

        $response->assertRedirect(route('petugas.data-siswa.index'));
        $student = Siswa::where('nis', '77123456')->firstOrFail();
        $studentUser = $student->user;

        $this->assertNotNull($studentUser);
        $this->assertSame('siswa', $studentUser->role);
        $this->assertSame($studentUser->id_user, $student->id_user);
        $this->assertTrue(Hash::check('Password123', $studentUser->password));
    }

    public function test_admin_report_rejects_reversed_date_range(): void
    {
        $admin = User::create([
            'nama' => 'Admin Uji',
            'username' => 'admin-uji',
            'email' => 'admin-uji@example.test',
            'password' => Hash::make('Password123'),
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.reports.index', [
                'dari' => '2026-12-31',
                'sampai' => '2026-12-01',
            ]))
            ->assertSessionHasErrors(['sampai']);
    }

    public function test_admin_cannot_deactivate_current_account(): void
    {
        $admin = User::create([
            'nama' => 'Admin Uji',
            'username' => 'admin-uji',
            'email' => 'admin-uji@example.test',
            'password' => Hash::make('Password123'),
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        $this->actingAs($admin)
            ->patchJson(route('admin.data-pengguna.status', $admin), ['status' => 'nonaktif'])
            ->assertStatus(422)
            ->assertJson(['ok' => false]);

        $this->assertSame('aktif', $admin->fresh()->status);
    }

    public function test_last_active_admin_cannot_be_deactivated(): void
    {
        $actor = User::create([
            'nama' => 'Admin Lama',
            'username' => 'admin-lama',
            'email' => 'admin-lama@example.test',
            'password' => Hash::make('Password123'),
            'role' => 'admin',
            'status' => 'nonaktif',
        ]);
        $lastAdmin = User::create([
            'nama' => 'Admin Terakhir',
            'username' => 'admin-terakhir',
            'email' => 'admin-terakhir@example.test',
            'password' => Hash::make('Password123'),
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        $this->actingAs($actor)
            ->patchJson(route('admin.data-pengguna.status', $lastAdmin), ['status' => 'nonaktif'])
            ->assertStatus(422)
            ->assertJson(['ok' => false]);

        $this->assertSame('aktif', $lastAdmin->fresh()->status);
    }

    public function test_duplicate_nis_and_email_are_rejected(): void
    {
        $petugas = User::create([
            'nama' => 'Petugas Uji',
            'username' => 'petugas-uji',
            'email' => 'petugas-uji@example.test',
            'password' => Hash::make('Password123'),
            'role' => 'petugas',
            'status' => 'aktif',
        ]);

        $existingUser = User::create([
            'nama' => 'Siswa Lama',
            'username' => 'siswa-lama',
            'email' => 'siswa-lama@example.test',
            'password' => Hash::make('Password123'),
            'role' => 'siswa',
            'status' => 'aktif',
        ]);
        Siswa::create([
            'nis' => '77111111',
            'nama' => 'Siswa Lama',
            'kelas' => 'X RPL',
            'id_user' => $existingUser->id_user,
            'status' => 'aktif',
        ]);

        $this->actingAs($petugas)->post(route('petugas.data-siswa.store'), [
            'nis' => '77111111',
            'nama' => 'Duplikat',
            'kelas' => 'XI RPL',
            'email' => 'siswa-lama@example.test',
            'username' => 'siswa-baru-2',
            'password' => 'Password123',
            'status' => 'aktif',
        ])->assertSessionHasErrors(['nis', 'email']);
    }
}
