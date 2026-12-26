<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ReportExportTest extends TestCase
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

        Schema::create('log_activities', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->text('subject');
            $table->text('url')->nullable();
            $table->string('method')->nullable();
            $table->string('ip_address')->nullable();
            $table->text('agent')->nullable();
            $table->timestamps();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->id('id_user');
            $table->string('nama')->nullable();
            $table->string('username')->unique();
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role', 20);
            $table->string('status', 20)->default('aktif');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('siswa', function (Blueprint $table) {
            $table->string('nis', 30)->primary();
            $table->string('nama');
            $table->string('kelas')->nullable();
            $table->unsignedBigInteger('id_user')->nullable();
            $table->timestamps();
        });

        Schema::create('kategori', function (Blueprint $table) {
            $table->id('idkategori');
            $table->string('ket_kategori');
        });

        Schema::create('admin', function (Blueprint $table) {
            $table->id('idpetugas');
            $table->string('nama');
            $table->unsignedBigInteger('id_user')->nullable();
        });

        Schema::create('lokasi', function (Blueprint $table) {
            $table->id('id_lokasi');
            $table->string('nama_lokasi');
        });

        Schema::create('input_aspirasi', function (Blueprint $table) {
            $table->id('idPelaporan');
            $table->string('nomor_pengaduan')->nullable();
            $table->string('nis', 30);
            $table->unsignedBigInteger('id_Kategori');
            $table->unsignedBigInteger('id_lokasi')->nullable();
            $table->unsignedBigInteger('id_sarana')->nullable();
            $table->string('Lokasi')->nullable();
            $table->string('judul')->nullable();
            $table->text('Ket')->nullable();
            $table->timestamps();
        });

        Schema::create('aspirasi', function (Blueprint $table) {
            $table->id('idfeedback');
            $table->unsignedBigInteger('idpelaporan');
            $table->unsignedBigInteger('idpetugas')->nullable();
            $table->string('status')->default('baru');
            $table->integer('progress')->default(0);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('sarana', function (Blueprint $table) {
            $table->id('id_sarana');
            $table->string('kode_sarana')->nullable();
            $table->string('nama_sarana');
            $table->unsignedBigInteger('idkategori')->nullable();
            $table->unsignedBigInteger('id_lokasi')->nullable();
            $table->timestamps();
        });

        $admin = User::create([
            'nama' => 'Admin Uji',
            'username' => 'admin-uji',
            'email' => 'admin-uji@example.test',
            'password' => Hash::make('Password123'),
            'role' => 'admin',
            'status' => 'aktif',
        ]);
        $this->actingAs($admin);

        DB::table('siswa')->insert(['nis' => '77123456', 'nama' => 'Siswa Uji', 'kelas' => 'XI RPL', 'created_at' => now(), 'updated_at' => now()]);
        $kategoriId = DB::table('kategori')->insertGetId(['ket_kategori' => 'Kelistrikan']);
        $lokasiId = DB::table('lokasi')->insertGetId(['nama_lokasi' => 'Laboratorium']);
        $reportId = DB::table('input_aspirasi')->insertGetId([
            'nomor_pengaduan' => 'PGD-UJI-001',
            'nis' => '77123456',
            'id_Kategori' => $kategoriId,
            'id_lokasi' => $lokasiId,
            'Lokasi' => 'Laboratorium',
            'judul' => 'Lampu mati',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('aspirasi')->insert([
            'idpelaporan' => $reportId,
            'status' => 'baru',
            'progress' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    protected function tearDown(): void
    {
        DB::purge('sqlite');
        DB::setDefaultConnection($this->originalConnection);
        config(['database.default' => $this->originalConnection]);
        parent::tearDown();
    }

    public function test_admin_can_download_filtered_csv(): void
    {
        $response = $this->get(route('admin.reports.csv.pengaduan', ['status' => 'baru']));

        $response->assertOk();
        $this->assertStringContainsString('text/csv', (string) $response->headers->get('Content-Type'));
        $this->assertStringContainsString('laporan_pengaduan_admin.csv', (string) $response->headers->get('Content-Disposition'));
    }

    public function test_admin_can_download_pdf(): void
    {
        $response = $this->get(route('admin.reports.pdf.pengaduan'));

        $response->assertOk();
        $this->assertSame('application/pdf', $response->headers->get('Content-Type'));
    }

    public function test_student_cannot_download_admin_report(): void
    {
        $student = User::create([
            'nama' => 'Siswa Uji',
            'username' => 'siswa-uji',
            'email' => 'siswa-uji@example.test',
            'password' => Hash::make('Password123'),
            'role' => 'siswa',
            'status' => 'aktif',
        ]);

        $this->actingAs($student)
            ->get(route('admin.reports.csv.pengaduan'))
            ->assertForbidden();
    }
}
