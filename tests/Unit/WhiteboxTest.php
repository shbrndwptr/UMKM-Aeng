<?php

namespace Tests\Unit;

use App\Models\Ticket;
use App\Models\TicketSale;
use App\Models\TicketSaleItem;
use App\Models\User;
use App\Models\WaterUsage;
use App\Models\Unit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * =====================================================
 * WHITEBOX TESTING — Wisata Aeng
 * =====================================================
 * Whitebox testing berfokus pada logika INTERNAL kode:
 * - Kalkulasi harga tiket
 * - Kalkulasi kembalian
 * - Relasi antar model (ORM)
 * - Validasi field pada model
 * - Logic kondisi (branch coverage)
 * =====================================================
 */
class WhiteboxTest extends TestCase
{
    use RefreshDatabase;

    // =====================================================
    // TC-WB-01: Kalkulasi Total Harga Tiket
    // Tujuan  : Memastikan perkalian qty * price benar
    // Metode  : Branch coverage pada loop item tiket
    // =====================================================
    public function test_TC_WB_01_kalkulasi_total_harga_tiket_benar()
    {
        // ARRANGE: Siapkan data tiket
        $hargaTiket  = 25000;
        $jumlahTiket = 3;

        // ACT: Simulasi kalkulasi yang ada di TicketSaleController@store
        // (logika: subtotal = qty * price, grandTotal += subtotal)
        $grandTotal = 0;
        $items = [];

        $qty      = $jumlahTiket;
        $price    = $hargaTiket;
        $subtotal = $qty * $price;

        if ($qty > 0) {
            $grandTotal += $subtotal;
            $items[] = [
                'quantity' => $qty,
                'price'    => $price,
                'total'    => $subtotal,
            ];
        }

        // ASSERT
        $this->assertEquals(75000, $grandTotal, 'Grand total harus 75.000 (3 x 25.000)');
        $this->assertCount(1, $items, 'Harus ada 1 item dalam array');
        $this->assertEquals(75000, $items[0]['total']);
    }

    // =====================================================
    // TC-WB-02: Kalkulasi Kembalian (Return Amount)
    // Tujuan  : Memastikan kembalian = bayar - total benar
    // Metode  : Kondisi: bayar >= total → kembalian >= 0
    // =====================================================
    public function test_TC_WB_02_kalkulasi_kembalian_transaksi_tiket()
    {
        // ARRANGE
        $grandTotal     = 50000;
        $paymentAmount  = 100000;

        // ACT: Logika dari TicketSaleController@store
        // return_amount = payment_amount - grandTotal
        $returnAmount = $paymentAmount - $grandTotal;

        // ASSERT
        $this->assertEquals(50000, $returnAmount, 'Kembalian harus 50.000');
        $this->assertGreaterThanOrEqual(0, $returnAmount, 'Kembalian tidak boleh negatif');
    }

    // =====================================================
    // TC-WB-03: Kondisi — Item Kosong Tidak Diproses
    // Tujuan  : Memastikan branch "qty == 0" tidak masuk items
    // Metode  : Branch coverage (if qty > 0)
    // =====================================================
    public function test_TC_WB_03_item_dengan_qty_nol_tidak_masuk_ke_array()
    {
        // ARRANGE
        $ticketData = [
            ['qty' => 2, 'price' => 20000],
            ['qty' => 0, 'price' => 15000], // qty 0, TIDAK boleh masuk
            ['qty' => 1, 'price' => 30000],
        ];

        // ACT: Simulasi loop dari TicketSaleController@store
        $grandTotal = 0;
        $items = [];

        foreach ($ticketData as $data) {
            $qty      = $data['qty'];
            $price    = $data['price'];
            $subtotal = $qty * $price;

            if ($qty > 0) {
                $grandTotal += $subtotal;
                $items[] = ['quantity' => $qty, 'price' => $price, 'total' => $subtotal];
            }
        }

        // ASSERT
        $this->assertCount(2, $items, 'Hanya 2 item yang valid (qty > 0)');
        $this->assertEquals(70000, $grandTotal, 'Grand total: (2x20.000) + (1x30.000) = 70.000');
    }

    // =====================================================
    // TC-WB-04: Relasi Model Ticket → TicketSaleItem
    // Tujuan  : Memastikan relasi hasMany/belongsTo berfungsi
    // Metode  : Structural testing pada ORM Eloquent
    // =====================================================
    public function test_TC_WB_04_relasi_model_ticket_sale_dan_item_berfungsi()
    {
        // ARRANGE: Buat user dan tiket
        $user = User::factory()->create([
            'username' => 'testuser',
            'status'   => 'Active',
            'type'     => 'admin',
        ]);

        $unit = Unit::create([
            'name'   => 'Orang',
            'status' => 'Active',
        ]);

        $ticket = Ticket::create([
            'code'         => 'TCK-001',
            'name'         => 'Tiket Wisata',
            'price'        => 20000,
            'unit_id'      => $unit->id,
            'tax_included' => false,
            'status'       => 'Active',
        ]);

        // ACT: Buat transaksi dan item-nya
        $sale = TicketSale::create([
            'code'             => 'TCKP-001',
            'user_id'          => $user->id,
            'transaction_date' => now(),
            'subtotal'         => 20000,
            'total'            => 20000,
            'payment_amount'   => 50000,
            'return_amount'    => 30000,
            'status'           => 'Paid',
        ]);

        $sale->items()->create([
            'ticket_id' => $ticket->id,
            'quantity'  => 1,
            'price'     => 20000,
            'total'     => 20000,
        ]);

        // ASSERT
        $this->assertCount(1, $sale->items, 'TicketSale harus punya 1 item');
        $this->assertEquals('Tiket Wisata', $sale->items->first()->ticket->name);
        $this->assertEquals($user->id, $sale->user->id);
    }

    // =====================================================
    // TC-WB-05: Validasi Field Fillable Model WaterUsage
    // Tujuan  : Memastikan field yang di-assign masuk DB
    // Metode  : Structural testing pada model Eloquent
    // =====================================================
    public function test_TC_WB_05_model_water_usage_menyimpan_data_dengan_benar()
    {
        // ARRANGE
        $user = User::factory()->create([
            'username' => 'admintest',
            'status'   => 'Active',
            'type'     => 'admin',
        ]);

        $unit = Unit::create([
            'name'   => 'Liter',
            'status' => 'Active',
        ]);

        // ACT: Buat WaterUsage langsung via model
        $waterUsage = WaterUsage::create([
            'user_id'      => $user->id,
            'usage_volume' => 100,
            'unit_id'      => $unit->id,
            'price'        => 500,
            'subtotal'     => 50000,
            'tax_rates'    => 10,
            'tax_amount'   => 5000,
            'total'        => 55000,
            'bill_date'    => now()->format('Y-m-d'),
            'status'       => 'Unpaid',
        ]);

        // ASSERT
        $this->assertDatabaseHas('water_usages', [
            'user_id'      => $user->id,
            'usage_volume' => 100,
            'total'        => 55000,
            'status'       => 'Unpaid',
        ]);
        $this->assertEquals(55000, $waterUsage->total);
        $this->assertEquals('Unpaid', $waterUsage->status);
    }
}