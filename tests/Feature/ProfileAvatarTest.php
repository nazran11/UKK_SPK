<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ProfileAvatarTest extends TestCase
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
            $table->string('avatar')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Storage::fake('public');
    }

    protected function tearDown(): void
    {
        DB::purge('sqlite');
        DB::setDefaultConnection($this->originalConnection);
        config(['database.default' => $this->originalConnection]);

        parent::tearDown();
    }

    public function test_upload_replaces_avatar_and_deletes_the_old_file(): void
    {
        $oldAvatar = 'avatars/old.png';
        Storage::disk('public')->put($oldAvatar, 'old avatar');
        $user = $this->createUser(['avatar' => $oldAvatar]);

        $this->actingAs($user)
            ->put(route('profil.update'), ['avatar' => $this->pngUpload()])
            ->assertRedirect()
            ->assertSessionHas('success');

        $user->refresh();

        $this->assertStringStartsWith('avatars/', $user->avatar);
        $this->assertTrue(Storage::disk('public')->exists($user->avatar));
        $this->assertFalse(Storage::disk('public')->exists($oldAvatar));
    }

    public function test_admin_petugas_and_siswa_can_upload_and_view_their_avatars(): void
    {
        foreach (['admin', 'petugas', 'siswa'] as $role) {
            $user = $this->createUser(['role' => $role]);

            $this->actingAs($user)
                ->put(route('profil.update'), ['avatar' => $this->pngUpload()])
                ->assertSessionHas('success');

            $user->refresh();

            $this->assertStringStartsWith('avatars/', $user->avatar);
            $this->assertTrue(Storage::disk('public')->exists($user->avatar));
            $this->actingAs($user)
                ->get(route('profil.edit'))
                ->assertOk()
                ->assertSee(asset('storage/' . $user->avatar));
        }
    }

    public function test_avatar_upload_is_limited_to_two_megabytes(): void
    {
        $user = $this->createUser();
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADUlEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC');
        $largeUpload = UploadedFile::fake()->createWithContent('large.png', $png . str_repeat('x', 2 * 1024 * 1024));

        $this->actingAs($user)
            ->from(route('profil.edit'))
            ->put(route('profil.update'), ['avatar' => $largeUpload])
            ->assertRedirect(route('profil.edit'))
            ->assertSessionHasErrors('avatar');

        $this->assertNull($user->fresh()->avatar);
    }

    public function test_missing_avatar_uses_the_name_initial_fallback(): void
    {
        $user = $this->createUser(['nama' => 'Siswa Contoh', 'avatar' => 'avatars/missing.png']);

        $this->actingAs($user)
            ->get(route('profil.edit'))
            ->assertOk()
            ->assertSee('<span class="avatar-fallback">S</span>', false)
            ->assertDontSee('storage/avatars/missing.png');
    }

    private function createUser(array $attributes = []): User
    {
        return User::create(array_merge([
            'nama' => 'Admin Contoh',
            'username' => 'user-' . uniqid(),
            'email' => uniqid() . '@example.test',
            'password' => 'password',
            'role' => 'admin',
            'status' => 'aktif',
        ], $attributes));
    }

    private function pngUpload(): UploadedFile
    {
        $content = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADUlEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC');

        return UploadedFile::fake()->createWithContent('avatar.png', $content);
    }
}