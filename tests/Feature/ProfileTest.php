<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengguna_terlogin_bisa_update_biodata(): void
    {
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@studify.id',
            'prodi' => 'Sistem Informasi',
            'fakultas' => 'Sains dan Teknologi',
            'current_semester' => 3,
        ]);

        $response = $this->actingAs($user)->put('/profile', [
            'name' => 'Nama Diperbarui',
            'email' => 'testupdate@studify.id',
            'prodi' => 'Teknik Komputer',
            'fakultas' => 'Sains dan Teknologi',
            'current_semester' => 4,
        ]);

        $response->assertRedirect('/profile');
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Nama Diperbarui',
            'email' => 'testupdate@studify.id',
            'prodi' => 'Teknik Komputer',
            'current_semester' => 4,
        ]);
    }

    public function test_pengguna_terlogin_bisa_ganti_tema(): void
    {
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@studify.id',
            'theme_preference' => 'light',
        ]);

        $response = $this->actingAs($user)->patch('/profile/preferences', [
            'theme' => 'dark',
        ]);

        $response->assertOk();
        $this->assertEquals('dark', $user->refresh()->theme_preference);
    }

    public function test_ubah_password_menolak_password_lama_salah(): void
    {
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@studify.id',
            'password' => bcrypt('passwordlama123'),
        ]);

        $response = $this->actingAs($user)->put('/profile/password', [
            'current_password' => 'salah',
            'password' => 'passwordbaru456',
            'password_confirmation' => 'passwordbaru456',
        ]);

        $response->assertSessionHasErrors('current_password');
    }

    public function test_ubah_password_berhasil_dengan_password_lama_benar(): void
    {
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@studify.id',
            'password' => bcrypt('passwordlama123'),
        ]);

        $response = $this->actingAs($user)->put('/profile/password', [
            'current_password' => 'passwordlama123',
            'password' => 'passwordbaru456',
            'password_confirmation' => 'passwordbaru456',
        ]);

        $response->assertRedirect('/profile');
        $this->assertAuthenticatedAs($user);
    }

    public function test_akses_profile_tanpa_login_redirect_ke_login(): void
    {
        $response = $this->get('/profile');

        $response->assertRedirect('/login');
    }
}