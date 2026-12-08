<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\UserSeeder;
use Database\Seeders\BarangSeeder;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class WargaAuthTest extends TestCase
{
    use DatabaseMigrations;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(UserSeeder::class);
        $this->seed(BarangSeeder::class);
    }

    public function test_member_registration_ajax(): void
    {
        $response = $this->postJson('/register-member', [
            'nama' => 'Joko Widodo',
            'email' => 'joko@warga.id',
            'alamat' => 'Jl. Kenari No. 15 RT 05 RW 02',
            'password' => 'password123',
            'konfirmasi_password' => 'password123',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => 'Registrasi warga berhasil! Silakan login untuk mulai meminjam fasilitas.',
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'joko@warga.id',
            'role_id' => 2,
            'is_active' => 1,
        ]);
    }

    public function test_member_login_success(): void
    {
        $response = $this->post('/login-member', [
            'email' => 'warga@example.com',
            'password' => 'password',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticated();
    }

    public function test_admin_login_success(): void
    {
        $response = $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        $response->assertRedirect('/admin/dashboard');
        $this->assertAuthenticated();
    }
}
