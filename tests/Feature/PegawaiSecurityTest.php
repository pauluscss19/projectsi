<?php

namespace Tests\Feature;

use App\Models\Pegawai;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PegawaiSecurityTest extends TestCase
{
    use RefreshDatabase;

    /**
     * User tidak boleh membuka halaman tambah pegawai.
     */
    public function test_user_cannot_open_admin_create_pegawai_page(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
        ]);

        $this->actingAs($user)
            ->get(route('pegawai.create'))
            ->assertForbidden();
    }

    /**
     * Admin dapat menambahkan pegawai dan mengunggah foto.
     */
    public function test_admin_can_create_pegawai_and_photo_path_is_saved(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $foto = UploadedFile::fake()->image('pegawai.jpg');

        $response = $this->actingAs($admin)->post(
            route('pegawai.store'),
            [
                'nama_pegawai' => 'Budi Santoso',
                'jenis_kelamin' => 'Laki-laki',
                'pendidikan_terakhir' => 'S1',
                'tanggal_lahir' => '1995-03-15',
                'foto' => $foto,
            ]
        );

        $response->assertRedirect(route('pegawai.index'));

        $pegawai = Pegawai::where(
            'nama_pegawai',
            'Budi Santoso'
        )->firstOrFail();

        $this->assertNotNull($pegawai->foto);

        Storage::disk('public')->assertExists(
            $pegawai->foto
        );
    }

    /**
     * User tidak boleh menambahkan pegawai melalui POST langsung.
     */
    public function test_user_cannot_create_pegawai_even_when_posting_directly(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
        ]);

        $this->actingAs($user)
            ->post(route('pegawai.store'), [
                'nama_pegawai' => 'Budi Santoso',
                'jenis_kelamin' => 'Laki-laki',
                'pendidikan_terakhir' => 'S1',
                'tanggal_lahir' => '1995-03-15',
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing(
            'pegawais',
            [
                'nama_pegawai' => 'Budi Santoso',
            ]
        );
    }

    /**
     * User tidak boleh mengakses manajemen pengguna.
     */
    public function test_user_cannot_access_user_management(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
        ]);

        $this->actingAs($user)
            ->get(route('users.index'))
            ->assertForbidden();
    }

    /**
     * Pengunjung yang belum login tidak boleh membuka dashboard.
     */
    public function test_guest_cannot_access_pegawai_dashboard(): void
    {
        $this->get(route('dashboard'))
            ->assertRedirect(route('login'));
    }

    /**
     * Admin tidak boleh mengunggah PDF sebagai foto.
     */
    public function test_admin_cannot_upload_pdf_as_pegawai_photo(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $file = UploadedFile::fake()->create(
            'dokumen.pdf',
            100,
            'application/pdf'
        );

        $response = $this->actingAs($admin)->post(
            route('pegawai.store'),
            [
                'nama_pegawai' => 'Pegawai Pengujian',
                'jenis_kelamin' => 'Laki-laki',
                'pendidikan_terakhir' => 'S1',
                'tanggal_lahir' => '1995-03-15',
                'foto' => $file,
            ]
        );

        $response->assertSessionHasErrors('foto');

        $this->assertDatabaseMissing(
            'pegawais',
            [
                'nama_pegawai' => 'Pegawai Pengujian',
            ]
        );
    }
}
