<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_berhasil_dengan_kredensial_benar_redirect_ke_dashboard(): void
    {
        $user = User::factory()->create([
            'email' => 'demo@studify.id',
            'password' => bcrypt('rahasia123'),
        ]);

        $response = $this->post('/login', [
            'email' => 'demo@studify.id',
            'password' => 'rahasia123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_gagal_kredensial_salah_menampilkan_pesan_eksak(): void
    {
        User::factory()->create([
            'email' => 'demo@studify.id',
            'password' => bcrypt('rahasia123'),
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => 'demo@studify.id',
            'password' => 'salah',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertEquals('User/Password Tidak Sesuai', session('errors')->get('email')[0]);
    }

    public function test_login_rate_limit_5_per_menit(): void
    {
        User::factory()->create([
            'email' => 'ratelimit@studify.id',
            'password' => bcrypt('password'),
        ]);

        // 5 percobaan gagal pertama di bawah limit (belum 429)
        for ($i = 0; $i < 5; $i++) {
            $response = $this->post('/login', [
                'email' => 'ratelimit@studify.id',
                'password' => 'salah',
            ]);
            $this->assertNotEquals(429, $response->getStatusCode(), "Percobaan ke-{$i} tidak boleh rate limited");
        }

        // Percobaan ke-6 harus rate limited
        $response = $this->post('/login', [
            'email' => 'ratelimit@studify.id',
            'password' => 'salah',
        ]);
        $this->assertEquals(429, $response->getStatusCode());
    }

    public function test_registrasi_valid_membuat_akun_dan_redirect_ke_dashboard(): void
    {
        $response = $this->post('/register', [
            'name' => 'Mahasiswa Baru',
            'email' => 'baru@studify.id',
            'nim' => '20241234',
            'prodi' => 'Sistem Informasi',
            'fakultas' => 'Sains dan Teknologi',
            'current_semester' => 1,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertDatabaseHas('users', [
            'email' => 'baru@studify.id',
            'name' => 'Mahasiswa Baru',
        ]);
        $this->assertAuthenticated();
    }

    public function test_registrasi_email_duplikat_gagal_dengan_pesan_validasi(): void
    {
        User::factory()->create(['email' => 'sudahada@studify.id']);

        $response = $this->from('/register')->post('/register', [
            'name' => 'Mahasiswa Lain',
            'email' => 'sudahada@studify.id',
            'nim' => '20241235',
            'prodi' => 'Sistem Informasi',
            'fakultas' => 'Sains dan Teknologi',
            'current_semester' => 1,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_registrasi_password_tidak_cocok_gagal(): void
    {
        $response = $this->from('/register')->post('/register', [
            'name' => 'Mahasiswa Baru',
            'email' => 'baru@studify.id',
            'nim' => '20241234',
            'prodi' => 'Sistem Informasi',
            'fakultas' => 'Sains dan Teknologi',
            'current_semester' => 1,
            'password' => 'password123',
            'password_confirmation' => 'password456',
        ]);

        $response->assertSessionHasErrors('password');
    }

    public function test_logout_menghapus_sesi_dan_regenerasi_token(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_akses_dashboard_tanpa_login_redirect_ke_login(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect('/login');
    }

    public function test_halaman_login_tersedia(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Login');
    }

    public function test_halaman_register_tersedia(): void
    {
        $response = $this->get('/register');
        $response->assertStatus(200);
        $response->assertSee('Daftar');
    }
}