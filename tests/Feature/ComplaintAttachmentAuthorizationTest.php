<?php

namespace Tests\Feature;

use App\Models\InputAspirasi;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ComplaintAttachmentAuthorizationTest extends TestCase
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

        Schema::create('siswa', function (Blueprint $table) {
            $table->string('nis', 30)->primary();
            $table->string('nama')->nullable();
            $table->string('kelas')->nullable();
            $table->unsignedBigInteger('id_user')->nullable();
        });

        Schema::create('admin', function (Blueprint $table) {
            $table->id('idpetugas');
            $table->unsignedBigInteger('id_user')->nullable();
        });

        Schema::create('input_aspirasi', function (Blueprint $table) {
            $table->id('idPelaporan');
            $table->string('nis', 30);
            $table->unsignedBigInteger('id_Kategori')->nullable();
            $table->string('foto_bukti')->nullable();
            $table->string('Lokasi')->nullable();
            $table->string('judul')->nullable();
            $table->text('Ket')->nullable();
            $table->timestamps();
        });

        Schema::create('kategori', function (Blueprint $table) {
            $table->id('idkategori');
            $table->string('ket_kategori');
        });

        Schema::create('aspirasi', function (Blueprint $table) {
            $table->id('idfeedback');
            $table->unsignedBigInteger('idpelaporan');
            $table->unsignedBigInteger('idpetugas')->nullable();
            $table->string('foto_sebelum')->nullable();
            $table->string('foto_sesudah')->nullable();
            $table->timestamps();
        });

        Schema::create('lampiran_pengaduan', function (Blueprint $table) {
            $table->id('id_lampiran');
            $table->unsignedBigInteger('id_pengaduan');
            $table->string('jalur_file')->nullable();
            $table->string('alamat_url')->nullable();
        });

        Schema::create('lampiran_penanganan', function (Blueprint $table) {
            $table->id('id_lampiran_penanganan');
            $table->unsignedBigInteger('id_penanganan');
            $table->string('jalur_file')->nullable();
        });

        Schema::create('pengaduan_status_history', function (Blueprint $table) {
            $table->id('id_history');
            $table->unsignedBigInteger('idpelaporan');
            $table->unsignedBigInteger('id_user')->nullable();
            $table->string('aktivitas')->nullable();
            $table->timestamps();
        });

        Schema::create('pengaduan_conversations', function (Blueprint $table) {
            $table->id('id_conversation');
            $table->unsignedBigInteger('idpelaporan')->unique();
            $table->timestamps();
        });

        Storage::fake('public');
        Storage::disk('public')->put($this->imagePath(), $this->pngContent());
    }

    protected function tearDown(): void
    {
        DB::purge('sqlite');
        DB::setDefaultConnection($this->originalConnection);
        config(['database.default' => $this->originalConnection]);

        parent::tearDown();
    }

    public function test_student_owner_can_view_attachment_even_if_nis_has_outer_whitespace(): void
    {
        $student = $this->createStudent(' 77310037 ');
        $this->createReport('77310037');

        $this->assertImageResponse($student);
    }

    public function test_another_student_cannot_view_the_attachment(): void
    {
        $student = $this->createStudent('77319999');
        $this->createReport('77310037');

        $this->actingAs($student)
            ->get(route('lampiran.show', ['path' => $this->imagePath()]))
            ->assertForbidden();
    }

    public function test_student_without_a_student_record_cannot_view_an_attachment(): void
    {
        $student = $this->createUser('siswa');
        $this->createReport('77310037');

        $this->actingAs($student)
            ->get(route('lampiran.show', ['path' => $this->imagePath()]))
            ->assertForbidden();
    }

    public function test_assigned_petugas_can_view_but_unassigned_petugas_cannot(): void
    {
        $assignedUser = $this->createUser('petugas');
        $assignedId = DB::table('admin')->insertGetId(['id_user' => $assignedUser->id_user]);
        $this->createReport('77310037', $assignedId);

        $this->assertImageResponse($assignedUser);

        $unassignedUser = $this->createUser('petugas');
        DB::table('admin')->insert(['id_user' => $unassignedUser->id_user]);

        $this->actingAs($unassignedUser)
            ->get(route('lampiran.show', ['path' => $this->imagePath()]))
            ->assertForbidden();
    }

    public function test_admin_can_view_a_database_linked_attachment(): void
    {
        $admin = $this->createUser('admin');
        $this->createReport('77310037');

        $this->assertImageResponse($admin);
    }

    public function test_admin_cannot_use_the_path_to_fetch_an_unlinked_file(): void
    {
        $admin = $this->createUser('admin');
        $unlinkedPath = 'images/pengaduan/unlinked.png';
        Storage::disk('public')->put($unlinkedPath, $this->pngContent());

        $this->actingAs($admin)
            ->get(route('lampiran.show', ['path' => $unlinkedPath]))
            ->assertNotFound();
    }

    public function test_admin_pengaduan_index_renders_reports_without_a_conversation(): void
    {
        $admin = $this->createUser('admin');
        $this->createStudent('77310037');
        DB::table('siswa')->where('nis', '77310037')->update([
            'nama' => 'Siswa Uji',
            'kelas' => '12 RPL',
        ]);
        DB::table('kategori')->insert(['ket_kategori' => 'Umum']);
        $report = $this->createReport('77310037');
        DB::table('input_aspirasi')->where('idPelaporan', $report->idPelaporan)->update([
            'id_Kategori' => 1,
            'Lokasi' => 'Ruang Uji',
            'judul' => 'Laporan tanpa percakapan',
            'Ket' => 'Pengujian render index.',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.pengaduan.daftar'))
            ->assertOk()
            ->assertSee('PGD-' . $report->idPelaporan);
    }

    public function test_student_detail_and_attachment_use_the_same_ownership_rule(): void
    {
        $student = $this->createStudent('77310037');
        $report = $this->createReport('77310037');

        $this->actingAs($student)
            ->get(route('siswa.pengaduan.show', $report))
            ->assertOk();

        $this->assertImageResponse($student);
    }

    public function test_petugas_detail_and_attachment_use_the_same_assignment_rule(): void
    {
        $petugas = $this->createUser('petugas');
        $petugasId = DB::table('admin')->insertGetId(['id_user' => $petugas->id_user]);
        $report = $this->createReport('77310037', $petugasId);

        $this->actingAs($petugas)
            ->get(route('petugas.pengaduan.show', $report))
            ->assertOk()
            ->assertDontSee('@else');

        $this->assertImageResponse($petugas);
    }

    public function test_petugas_progress_requires_the_existing_assignment(): void
    {
        $assignedUser = $this->createUser('petugas');
        $assignedId = DB::table('admin')->insertGetId(['id_user' => $assignedUser->id_user]);
        $report = $this->createReport('77310037', $assignedId);

        $this->actingAs($assignedUser)
            ->post(route('petugas.pengaduan.progress', $report), [])
            ->assertRedirect()
            ->assertSessionHasErrors(['progress', 'progress_note']);

        $otherUser = $this->createUser('petugas');
        DB::table('admin')->insert(['id_user' => $otherUser->id_user]);

        $this->actingAs($otherUser)
            ->post(route('petugas.pengaduan.progress', $report), [])
            ->assertForbidden();
    }

    public function test_missing_file_returns_not_found(): void
    {
        $student = $this->createStudent('77310037');
        $missingPath = 'images/pengaduan/missing.png';
        $this->createReport('77310037', null, $missingPath);

        $this->actingAs($student)
            ->get(route('lampiran.show', ['path' => $missingPath]))
            ->assertNotFound();
    }

    public function test_guest_cannot_view_attachment(): void
    {
        $this->createReport('77310037');

        $this->get(route('lampiran.show', ['path' => $this->imagePath()]))
            ->assertRedirect(route('login'));
    }

    public function test_file_path_must_be_a_safe_relative_path(): void
    {
        $student = $this->createStudent('77310037');
        $this->createReport('77310037');

        $this->actingAs($student)
            ->get('/lampiran/images/../secret.png')
            ->assertNotFound();
    }

    private function createUser(string $role): User
    {
        return User::create([
            'nama' => ucfirst($role) . ' Uji',
            'username' => $role . '-' . uniqid(),
            'email' => uniqid() . '@example.test',
            'password' => 'password',
            'role' => $role,
            'status' => 'aktif',
        ]);
    }

    private function createStudent(string $nis): User
    {
        $user = $this->createUser('siswa');
        DB::table('siswa')->insert(['nis' => $nis, 'id_user' => $user->id_user]);

        return $user;
    }

    private function createReport(string $nis, ?int $petugasId = null, ?string $path = null): InputAspirasi
    {
        $path ??= $this->imagePath();
        $report = InputAspirasi::create([
            'nis' => $nis,
            'foto_bukti' => $path,
        ]);

        DB::table('aspirasi')->insert([
            'idpelaporan' => $report->idPelaporan,
            'idpetugas' => $petugasId,
        ]);
        DB::table('lampiran_pengaduan')->insert([
            'id_pengaduan' => $report->idPelaporan,
            'jalur_file' => $path,
        ]);

        return $report;
    }

    private function assertImageResponse(User $user): void
    {
        $response = $this->actingAs($user)
            ->get(route('lampiran.show', ['path' => $this->imagePath()]));

        $response->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->assertSame($this->pngContent(), $response->getContent());
    }

    private function imagePath(): string
    {
        return 'images/pengaduan/test.png';
    }

    private function pngContent(): string
    {
        return base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADUlEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC');
    }
}