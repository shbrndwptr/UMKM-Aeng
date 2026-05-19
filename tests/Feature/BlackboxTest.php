<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\TicketSale;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 * =====================================================
 * BLACKBOX TESTING — Wisata Aeng
 * =====================================================
 * Blackbox testing berfokus pada INPUT & OUTPUT:
 * - Tidak perlu tahu logika dalam kode
 * - Cukup test: "kalau input X, output harus Y"
 * - Fokus pada route, HTTP status, redirect, dan response
 * =====================================================
 */
class BlackboxTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Helper: buat user admin dengan role dan login
     */
    private function createAdminAndLogin(): User
    {
        $role = Role::firstOrCreate(['name' => 'superadmin', 'guard_name' => 'web']);

        $user = User::factory()->create([
            'username' => 'admintest',
            'status'   => 'Active',
            'type'     => 'admin',
        ]);

        $user->assignRole($role);
        $this->actingAs($user, 'web');

        return $user;
    }

    // =====================================================
    // TC-BB-01: Halaman Login Dapat Diakses
    // Input   : GET /auth/login
    // Expected: HTTP 200
    // =====================================================
    public function test_TC_BB_01_halaman_login_dapat_diakses()
    {
        $response = $this->get('/auth/login');
        $response->assertStatus(200);
    }

    // =====================================================
    // TC-BB-02: Login dengan Kredensial Salah Ditolak
    // Input   : POST /auth/login, username/password salah
    // Expected: Redirect balik, ada error validasi
    // =====================================================
    public function test_TC_BB_02_login_dengan_kredensial_salah_ditolak()
    {
        User::factory()->create([
            'username' => 'admintest',
            'password' => bcrypt('password123'),
            'status'   => 'Active',
            'type'     => 'admin',
        ]);

        $response = $this->post('/auth/login', [
            'username' => 'admintest',
            'password' => 'passwordSALAH',
        ]);

        $response->assertStatus(302);
        $response->assertSessionHasErrors('username');
    }

    // =====================================================
    // TC-BB-03: Login dengan Kredensial Benar Berhasil
    // Input   : POST /auth/login, data valid
    // Expected: Redirect ke dashboard
    // =====================================================
    public function test_TC_BB_03_login_dengan_kredensial_benar_berhasil()
    {
        Role::firstOrCreate(['name' => 'superadmin', 'guard_name' => 'web']);

        User::factory()->create([
            'username' => 'adminbenar',
            'password' => bcrypt('password123'),
            'status'   => 'Active',
            'type'     => 'admin',
        ]);

        $response = $this->post('/auth/login', [
            'username' => 'adminbenar',
            'password' => 'password123',
        ]);

        $response->assertStatus(302);
        $response->assertSessionHasNoErrors();
    }

    // =====================================================
    // TC-BB-04: Dashboard Tidak Bisa Diakses Tanpa Login
    // Input   : GET /dashboard tanpa session login
    // Expected: Redirect ke halaman login (302)
    // =====================================================
    public function test_TC_BB_04_dashboard_tidak_bisa_diakses_tanpa_login()
    {
        $response = $this->get('/dashboard');

        $response->assertStatus(302);
        $response->assertRedirect(route('admin.login'));
    }

    // =====================================================
    // TC-BB-05: Halaman Daftar Tiket Dapat Diakses Admin
    // Input   : GET /tickets (user terautentikasi)
    // Expected: HTTP 200
    // =====================================================
    public function test_TC_BB_05_halaman_daftar_tiket_dapat_diakses_admin()
    {
        $this->createAdminAndLogin();

        $response = $this->get('/tickets');

        $response->assertStatus(200);
    }
}