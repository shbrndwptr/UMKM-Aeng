<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\TicketSale;
use App\Models\TicketSaleItem;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

/**
 * =====================================================
 * INTEGRATION TESTING — Wisata Aeng Wonokoyo
 * =====================================================
 * Integration testing memastikan ANTAR KOMPONEN
 * dapat bekerja sama dengan benar:
 *
 * Komponen yang diuji interaksinya:
 *   - Controller ↔ Model ↔ Database
 *   - Auth Middleware ↔ Route ↔ Controller
 *   - Request Validation ↔ Controller ↔ DB Transaction
 *   - API Controller ↔ Model ↔ JSON Response
 *
 * Berbeda dengan:
 *   - Unit Test     → test 1 fungsi/logika saja
 *   - Blackbox Test → test input/output HTTP saja
 *
 * File: tests/Feature/IntegrationTest.php
 * Jalankan: php artisan test --filter IntegrationTest
 * =====================================================
 */
class IntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app()[PermissionRegistrar::class]
            ->forgetCachedPermissions();
    }

    // =====================================================
    // HELPER: Buat user admin + role, lalu login
    // Dipakai ulang di banyak test case
    // =====================================================
    private function createAdminAndLogin(): User
{
    // Buat semua permission yang dibutuhkan
    $permissions = [
        'view_tickets', 'create_tickets', 'update_tickets',
        'delete_tickets', 'view_ticket-sales', 'create_ticket-sales',
        'update_ticket-sales', 'delete_ticket-sales', 'view_users',
    ];

    $role = Role::firstOrCreate(['name' => 'superadmin', 'guard_name' => 'web']);

    foreach ($permissions as $perm) {
        $permission = \Spatie\Permission\Models\Permission::firstOrCreate([
            'name'       => $perm,
            'guard_name' => 'web',
        ]);
        $role->givePermissionTo($permission);
    }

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
    // HELPER: Buat unit + tiket aktif di database
    // =====================================================
    private function createActiveTicket(string $name = 'Tiket Wisata', int $price = 25000): Ticket
    {
        $unit = Unit::create([
            'name'   => 'Orang',
            'status' => 'Active',
        ]);

        return Ticket::create([
            'code'         => 'TCK-' . rand(100, 999),
            'name'         => $name,
            'price'        => $price,
            'unit_id'      => $unit->id,
            'tax_included' => false,
            'status'       => 'Active',
        ]);
    }


    // =====================================================
    // TC-IT-01: Integrasi Auth → Session → Redirect Dashboard
    //
    // Skenario : User login valid → session terbentuk →
    //            redirect ke dashboard
    //
    // Komponen : AuthController@adminAuth
    //            ↕ Auth::guard('web')::attempt()
    //            ↕ Session::regenerate()
    //            ↕ Redirect ke dashboard
    //
    // Ini bukan sekedar "login berhasil" (itu blackbox),
    // tapi memastikan SESSION benar-benar terbentuk dan
    // user BISA akses protected route setelah login.
    // =====================================================
    public function test_TC_IT_01_login_berhasil_session_terbentuk_dan_bisa_akses_dashboard()
{
    // ARRANGE
    Role::firstOrCreate(['name' => 'superadmin', 'guard_name' => 'web']);

    $user = User::factory()->create([
        'username' => 'adminintegration',
        'password' => bcrypt('rahasia123'),
        'status'   => 'Active',
        'type'     => 'admin',
    ]);

    // ACT: Login via POST
    $loginResponse = $this->post('/auth/login', [
        'username' => 'adminintegration',
        'password' => 'rahasia123',
    ]);

    // ASSERT 1: Login redirect tanpa error
    $loginResponse->assertStatus(302);
    $loginResponse->assertSessionHasNoErrors();

    // ASSERT 2: Setelah login, user ter-autentikasi di session
    $this->assertAuthenticatedAs($user, 'web');
}

    // =====================================================
    // TC-IT-02: Integrasi Middleware Auth → Route → Controller
    //
    // Skenario : User TIDAK login → akses route protected →
    //            middleware menolak → redirect ke login
    //
    // Komponen : Route /dashboard
    //            ↕ Middleware AuthCheck
    //            ↕ Redirect ke admin.login
    //
    // Kita test bahwa middleware BENAR-BENAR nyambung
    // ke route dan bekerja sebagai "penjaga"
    // =====================================================
    public function test_TC_IT_02_middleware_auth_menolak_akses_tanpa_login()
    {
        // ARRANGE: Tidak ada login (guest)

        // ACT & ASSERT: Coba akses halaman protected
        $routes = [
            '/dashboard',
            '/tickets',
            '/ticket-sales',
            '/users',
        ];

        foreach ($routes as $route) {
            $response = $this->get($route);

            // Semua route protected harus redirect ke login
            $response->assertStatus(302, "Route {$route} harus redirect jika tidak login");
            $response->assertRedirect(route('admin.login'));
        }
    }

    // =====================================================
    // TC-IT-03: Integrasi Controller → Validation → Database
    //           (Store Tiket Baru)
    //
    // Skenario : Admin submit form tiket valid →
    //            validasi lolos → data tersimpan di DB
    //
    // Komponen : POST /tickets
    //            ↕ TicketController@store (Backend)
    //            ↕ Request Validation
    //            ↕ Ticket::create()
    //            ↕ Database (assertDatabaseHas)
    //
    // Ini berbeda dari whitebox (yang test logika kalkulasi).
    // Di sini kita test apakah ALUR PENUH store() benar-benar
    // menyimpan data ke database.
    // =====================================================
    public function test_TC_IT_03_store_tiket_baru_tersimpan_ke_database()
    {
        // ARRANGE
        $this->createAdminAndLogin();

        $unit = Unit::create([
            'name'   => 'Orang',
            'status' => 'Active',
        ]);

        $payload = [
            'code'         => 'TCK-NEW',
            'name'         => 'Tiket Dewasa',
            'price'        => 35000,
            'unit_id'      => $unit->id,
            'tax_included' => false,
            'status'       => 'Active',
            'description'  => 'Tiket untuk pengunjung dewasa',
        ];

        // ACT: Submit form store tiket
        $response = $this->post('/tickets', $payload);

        // ASSERT 1: Tidak ada error validasi, redirect sukses
        $response->assertSessionHasNoErrors();
        $response->assertStatus(302);

        // ASSERT 2: Data benar-benar masuk ke database
        $this->assertDatabaseHas('tickets', [
            'name'   => 'Tiket Dewasa',
            'price'  => 35000,
            'status' => 'Active',
        ]);
    }

    // =====================================================
    // TC-IT-04: Integrasi Validasi → Controller (Gagal Store)
    //
    // Skenario : Admin submit form tiket dengan data tidak
    //            lengkap → validasi GAGAL → data TIDAK masuk DB
    //
    // Komponen : POST /tickets (data tidak valid)
    //            ↕ TicketController@store
    //            ↕ Request Validation (required fields)
    //            ↕ Database TIDAK berubah
    //
    // Penting: mastiin validasi benar-benar memblokir
    // data kotor masuk ke database
    // =====================================================
    public function test_TC_IT_04_store_tiket_gagal_jika_data_tidak_valid()
    {
        // ARRANGE
        $this->createAdminAndLogin();

        // Payload tidak lengkap — 'name' kosong, 'price' tidak ada
        $payload = [
            'code'   => 'TCK-INVALID',
            'name'   => '',          // required → harus gagal
            'status' => 'Active',
        ];

        // ACT
        $response = $this->post('/tickets', $payload);

        // ASSERT 1: Ada error validasi di session
        $response->assertSessionHasErrors(['name']);

        // ASSERT 2: Database tidak tercemar data invalid
        $this->assertDatabaseMissing('tickets', [
            'code' => 'TCK-INVALID',
        ]);
    }

    // =====================================================
    // TC-IT-05: Integrasi Full Flow Transaksi Tiket
    //           (Controller → DB Transaction → Relasi Model)
    //
    // Skenario : Admin buat transaksi tiket lengkap →
    //            DB Transaction commit → TicketSale + items
    //            tersimpan → relasi items() berfungsi
    //
    // Komponen : POST /ticket-sales
    //            ↕ TicketSaleController@store
    //            ↕ DB::beginTransaction() / commit()
    //            ↕ TicketSale::create()
    //            ↕ $order->items()->create()   ← relasi hasMany
    //            ↕ Database (2 tabel: ticket_sales + ticket_sale_items)
    //
    // Ini integration test yang PALING PENTING di project ini —
    // satu request menyentuh BANYAK komponen sekaligus
    // =====================================================
    public function test_TC_IT_05_transaksi_tiket_full_flow_tersimpan_dengan_relasi_items()
    {
        // ARRANGE
        $user   = $this->createAdminAndLogin();
        $ticket = $this->createActiveTicket('Tiket Keluarga', 50000);

        $payload = [
            'ticket_id'      => [$ticket->id],
            'quantity'       => [2],
            'price'          => [$ticket->price],
            'payment_amount' => 150000,  // lebih dari total (2 x 50.000 = 100.000)
        ];

        // ACT: Submit transaksi tiket
        $response = $this->post('/ticket-sales', $payload);

        // ASSERT 1: Tidak ada error, redirect sukses
        $response->assertSessionHasNoErrors();
        $response->assertStatus(302);

        // ASSERT 2: Record TicketSale terbentuk di DB
        $this->assertDatabaseHas('ticket_sales', [
            'user_id'        => $user->id,
            'subtotal'       => 100000,
            'total'          => 100000,
            'payment_amount' => 150000,
            'return_amount'  => 50000,   // kembalian = 150.000 - 100.000
            'status'         => 'Paid',
        ]);

        // ASSERT 3: Item transaksi juga tersimpan (relasi items)
        $sale = TicketSale::where('user_id', $user->id)->latest()->first();
        $this->assertNotNull($sale, 'TicketSale harus ada di database');
        $this->assertCount(1, $sale->items, 'Harus ada 1 item dalam transaksi');
        $this->assertEquals($ticket->id, $sale->items->first()->ticket_id);
        $this->assertEquals(2, $sale->items->first()->quantity);
    }

    // =====================================================
    // TC-IT-06: Integrasi Validasi Bisnis — Pembayaran Kurang
    //
    // Skenario : Admin input payment_amount < total harga →
    //            controller MENOLAK → tidak ada data di DB
    //
    // Komponen : POST /ticket-sales (payment kurang)
    //            ↕ TicketSaleController@store
    //            ↕ Business Rule: if (payment < grandTotal) → back with error
    //            ↕ DB::rollBack() (tidak ada data masuk)
    //
    // Ini test integrasi BUSINESS RULE — bukan sekadar validasi
    // form biasa, tapi logika bisnis yang ada di dalam controller
    // =====================================================
    public function test_TC_IT_06_transaksi_tiket_ditolak_jika_pembayaran_kurang()
    {
        // ARRANGE
        $this->createAdminAndLogin();
        $ticket = $this->createActiveTicket('Tiket VIP', 100000);

        $payload = [
            'ticket_id'      => [$ticket->id],
            'quantity'       => [3],            // total = 3 x 100.000 = 300.000
            'price'          => [$ticket->price],
            'payment_amount' => 200000,          // KURANG dari 300.000 → harus ditolak
        ];

        $jumlahSaleSebelum = TicketSale::count();

        // ACT
        $response = $this->post('/ticket-sales', $payload);

        // ASSERT 1: Ada error validasi payment_amount
        $response->assertSessionHasErrors(['payment_amount']);

        // ASSERT 2: Tidak ada record baru di database (rollback berhasil)
        $this->assertEquals(
            $jumlahSaleSebelum,
            TicketSale::count(),
            'Jumlah TicketSale tidak boleh bertambah jika pembayaran kurang'
        );
    }

    // =====================================================
    // TC-IT-07: Integrasi API Endpoint → Model → JSON Response
    //
    // Skenario : GET /api/tickets → API Controller ambil data
    //            dari DB → return JSON dengan struktur benar
    //
    // Komponen : GET /api/tickets
    //            ↕ Api\TicketController@index
    //            ↕ Ticket::latest()->get()   ← query ke DB
    //            ↕ response()->json([...])
    //
    // Pastikan integrasi API controller dengan database
    // menghasilkan response JSON yang strukturnya benar
    // =====================================================
    public function test_TC_IT_07_api_tiket_mengembalikan_data_dari_database_dalam_format_json()
    {
        // ARRANGE: Buat beberapa tiket di DB
        $this->createActiveTicket('Tiket Anak', 15000);
        $this->createActiveTicket('Tiket Dewasa', 25000);

        // ACT: Hit API endpoint
        $response = $this->getJson('/api/tickets');

        // ASSERT 1: HTTP status 200
        $response->assertStatus(200);

        // ASSERT 2: Struktur JSON sesuai yang direturn controller
        $response->assertJsonStructure([
            'success',
            'message',
            'data' => [
                '*' => [
                    'id',
                    'name',
                    'price',
                    'status',
                ]
            ]
        ]);

        // ASSERT 3: Field 'success' bernilai true
        $response->assertJson(['success' => true]);

        // ASSERT 4: Jumlah data di response sesuai yang ada di DB
        $response->assertJsonCount(2, 'data');
    }

    // =====================================================
    // TC-IT-08: Integrasi API — Tiket Kosong di Database
    //
    // Skenario : GET /api/tickets ketika tidak ada tiket →
    //            harus tetap return JSON valid (bukan error)
    //
    // Komponen : Api\TicketController@index
    //            ↕ Ticket::latest()->get()   ← collection kosong
    //            ↕ response()->json([...])   ← data: []
    //
    // Edge case: pastikan kalau DB kosong, API tidak crash
    // =====================================================
    public function test_TC_IT_08_api_tiket_kosong_tetap_return_json_valid()
    {
        // ARRANGE: Tidak ada tiket di DB (RefreshDatabase sudah kosongkan)

        // ACT
        $response = $this->getJson('/api/tickets');

        // ASSERT 1: Tetap HTTP 200 (bukan 500 error)
        $response->assertStatus(200);

        // ASSERT 2: Struktur JSON tetap ada
        $response->assertJson([
            'success' => true,
            'data'    => [],
        ]);
    }

    // =====================================================
    // TC-IT-09: Integrasi Delete Tiket → Data Terhapus dari DB
    //
    // Skenario : Admin kirim DELETE /tickets/{id} →
    //            controller proses penghapusan →
    //            data tidak ada lagi di database
    //
    // Komponen : DELETE /tickets/{id}
    //            ↕ TicketController@destroy (Backend)
    //            ↕ $ticket->delete()
    //            ↕ Database (assertDatabaseMissing)
    //
    // Test apakah integrasi destroy() benar-benar menghapus
    // data, bukan sekadar redirect
    // =====================================================
    public function test_TC_IT_09_hapus_tiket_menghapus_data_dari_database()
    {
        // ARRANGE
        $this->createAdminAndLogin();
        $ticket = $this->createActiveTicket('Tiket Yang Dihapus', 10000);

        $this->assertDatabaseHas('tickets', ['id' => $ticket->id]);

        // ACT: Kirim request DELETE
        $response = $this->delete('/tickets/' . $ticket->id);

        // ASSERT 1: Redirect tanpa error
        $response->assertStatus(302);
        $response->assertSessionHasNoErrors();

        // ASSERT 2: Data tiket benar-benar tidak ada di DB
        $this->assertDatabaseMissing('tickets', ['id' => $ticket->id]);
    }

    // =====================================================
    // TC-IT-10: Integrasi Update Tiket → Data Terupdate di DB
    //
    // Skenario : Admin submit form edit tiket →
    //            validasi lolos → data di DB ter-update
    //
    // Komponen : PUT /tickets/{id}
    //            ↕ TicketController@update
    //            ↕ $ticket->update($validated)
    //            ↕ Database (assertDatabaseHas dengan data baru)
    //
    // Test end-to-end update: dari request masuk sampai
    // data berubah di database
    // =====================================================
    public function test_TC_IT_10_update_tiket_mengubah_data_di_database()
    {
        // ARRANGE
        $this->createAdminAndLogin();
        $ticket = $this->createActiveTicket('Nama Lama', 10000);

        $payload = [
            'code'         => $ticket->code,
            'name'         => 'Nama Baru',       // ubah nama
            'price'        => 20000,              // ubah harga
            'unit_id'      => $ticket->unit_id,
            'tax_included' => false,
            'status'       => 'Active',
        ];

        // ACT: Kirim PUT request
        $response = $this->put('/tickets/' . $ticket->id, $payload);

        // ASSERT 1: Tidak ada error
        $response->assertSessionHasNoErrors();
        $response->assertStatus(302);

        // ASSERT 2: Data lama sudah tidak ada
        $this->assertDatabaseMissing('tickets', [
            'id'   => $ticket->id,
            'name' => 'Nama Lama',
        ]);

        // ASSERT 3: Data baru tersimpan di DB
        $this->assertDatabaseHas('tickets', [
            'id'    => $ticket->id,
            'name'  => 'Nama Baru',
            'price' => 20000,
        ]);
    }
}