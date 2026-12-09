<?php

namespace Tests\Feature;

use App\Models\BahanBaku;
use App\Models\DetailResep;
use App\Models\Notifikasi;
use App\Models\PeriodePo;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\Produksi;
use App\Models\Resep;
use App\Models\Role;
use App\Models\StokBahan;
use App\Models\Supplier;
use App\Models\Transaksi;
use App\Models\User;
use App\Services\Midtrans\PaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class ManisGurihTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $customerA;
    private User $customerB;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create();
        $this->admin->assignRole(Role::ADMIN)->save();

        $this->customerA = User::factory()->create(['phone' => '081234567890', 'address' => 'Jl. A']);
        $this->customerA->assignRole(Role::CUSTOMER)->save();

        $this->customerB = User::factory()->create(['phone' => '081234567891', 'address' => 'Jl. B']);
        $this->customerB->assignRole(Role::CUSTOMER)->save();
    }

    public function test_register_selalu_menetapkan_role_customer_dan_validasi_konfirmasi(): void
    {
        $res = $this->post('/register', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '081234567899',
            'address' => 'Jl. Kaliurang',
            'password' => 'Rahasia123',
            'password_confirmation' => 'Rahasia123',
            'role' => 'admin', // upaya injeksi role harus diabaikan
        ]);

        $res->assertRedirect(route('landing'));
        $budi = User::where('email', 'budi@example.com')->firstOrFail();
        $this->assertSame(Role::CUSTOMER, $budi->role);
        $this->assertFalse($budi->isAdmin());
    }

    public function test_middleware_memblokir_tamu_dan_customer_di_area_admin(): void
    {
        $this->get('/checkout')->assertRedirect(route('login'));
        $this->get('/admin')->assertRedirect(route('login'));

        $this->actingAs($this->customerA)->get('/admin')->assertForbidden();
        $this->actingAs($this->admin)->get('/admin')->assertOk();
    }

    public function test_policy_mencegah_customer_mengakses_pesanan_dan_notifikasi_milik_orang_lain(): void
    {
        $produk = Produk::create([
            'nama_produk' => 'Bolu Cokelat',
            'slug' => 'bolu-cokelat',
            'harga' => 50000,
            'jenis_penjualan' => Produk::READY,
            'stok_ready' => 5,
            'stok_minimum' => 1,
            'aktif' => true,
        ]);

        $this->actingAs($this->customerA)->post('/keranjang', ['id_produk' => $produk->id_produk, 'jumlah' => 2]);
        $this->actingAs($this->customerA)->post('/checkout', [
            'tanggal_ambil' => now()->addDay()->toDateString(),
        ])->assertRedirect();

        $pesanan = Pesanan::firstOrFail();
        $notifA = Notifikasi::where('id_user', $this->customerA->id)->firstOrFail();

        $this->actingAs($this->customerB)->get(route('pesanan.show', $pesanan->kode_pesanan))->assertForbidden();
        $this->actingAs($this->customerB)->get(route('pembayaran.show', $pesanan->kode_pesanan))->assertForbidden();
        $this->actingAs($this->customerB)->post(route('notifikasi.baca', $notifA))->assertForbidden();
    }

    public function test_ready_stock_checkout_reservasi_stok_dan_webhook_midtrans_idempoten(): void
    {
        Config::set('midtrans.server_key', 'SB-Mid-server-TESTKEY');
        Config::set('midtrans.verify_status_via_api', false);

        $produk = Produk::create([
            'nama_produk' => 'Kastengel',
            'slug' => 'kastengel',
            'harga' => 100000,
            'jenis_penjualan' => Produk::READY,
            'stok_ready' => 5,
            'stok_minimum' => 1,
            'aktif' => true,
        ]);

        $this->actingAs($this->customerA)->post('/keranjang', ['id_produk' => $produk->id_produk, 'jumlah' => 2]);
        $this->actingAs($this->customerA)->post('/checkout', ['tanggal_ambil' => now()->toDateString()]);

        $this->assertSame(3, $produk->fresh()->stok_ready);

        $transaksi = Transaksi::firstOrFail();
        $gross = number_format((float) $transaksi->jumlah_bayar, 2, '.', '');
        $sig = hash('sha512', $transaksi->midtrans_order_id . '200' . $gross . 'SB-Mid-server-TESTKEY');

        // Signature salah ditolak 403
        $this->postJson('/payment/midtrans/notification', [
            'order_id' => $transaksi->midtrans_order_id,
            'status_code' => '200',
            'gross_amount' => $gross,
            'transaction_status' => 'settlement',
            'signature_key' => 'salah',
        ])->assertStatus(403);

        // Nominal tidak cocok ditolak 422
        $badSig = hash('sha512', $transaksi->midtrans_order_id . '200' . '1000.00' . 'SB-Mid-server-TESTKEY');
        $this->postJson('/payment/midtrans/notification', [
            'order_id' => $transaksi->midtrans_order_id,
            'status_code' => '200',
            'gross_amount' => '1000.00',
            'transaction_status' => 'settlement',
            'signature_key' => $badSig,
        ])->assertStatus(422);

        // Notifikasi valid + duplikat (idempoten)
        $payload = [
            'order_id' => $transaksi->midtrans_order_id,
            'status_code' => '200',
            'gross_amount' => $gross,
            'transaction_status' => 'settlement',
            'payment_type' => 'qris',
            'signature_key' => $sig,
        ];
        $this->postJson('/payment/midtrans/notification', $payload)->assertOk();
        $this->postJson('/payment/midtrans/notification', $payload)->assertOk();

        $this->assertSame(Transaksi::PAID, $transaksi->fresh()->status_bayar);
        $this->assertSame(Pesanan::DIBAYAR, $transaksi->pesanan->fresh()->status);
    }

    public function test_expire_webhook_mengembalikan_stok_sekali_saja(): void
    {
        Config::set('midtrans.server_key', 'SB-Mid-server-TESTKEY');
        Config::set('midtrans.verify_status_via_api', false);

        $produk = Produk::create([
            'nama_produk' => 'Risoles',
            'slug' => 'risoles',
            'harga' => 40000,
            'jenis_penjualan' => Produk::READY,
            'stok_ready' => 10,
            'stok_minimum' => 2,
            'aktif' => true,
        ]);

        $this->actingAs($this->customerA)->post('/keranjang', ['id_produk' => $produk->id_produk, 'jumlah' => 3]);
        $this->actingAs($this->customerA)->post('/checkout', ['tanggal_ambil' => now()->toDateString()]);
        $this->assertSame(7, $produk->fresh()->stok_ready);

        $transaksi = Transaksi::firstOrFail();
        $gross = number_format((float) $transaksi->jumlah_bayar, 2, '.', '');
        $sig = hash('sha512', $transaksi->midtrans_order_id . '202' . $gross . 'SB-Mid-server-TESTKEY');

        $payload = [
            'order_id' => $transaksi->midtrans_order_id,
            'status_code' => '202',
            'gross_amount' => $gross,
            'transaction_status' => 'expire',
            'signature_key' => $sig,
        ];

        $this->postJson('/payment/midtrans/notification', $payload)->assertOk();
        $this->postJson('/payment/midtrans/notification', $payload)->assertOk();

        $this->assertSame(10, $produk->fresh()->stok_ready);
        $this->assertSame(Pesanan::KEDALUWARSA, $transaksi->pesanan->fresh()->status);
    }

    public function test_preorder_kuota_pembelian_bahan_dan_produksi_idempoten(): void
    {
        $bahan = BahanBaku::create(['nama_bahan' => 'Tepung', 'satuan_default' => 'gram']);
        StokBahan::create([
            'id_bahan' => $bahan->id_bahan,
            'stok_tersedia' => 100,
            'stok_minimum' => 50,
            'tanggal_update' => now()->toDateString(),
        ]);
        $supplier = Supplier::create(['nama_supplier' => 'Supplier A']);

        // Admin beli bahan +500 gram
        $this->actingAs($this->admin)->post('/admin/pembelian', [
            'id_supplier' => $supplier->id_supplier,
            'tanggal' => now()->toDateString(),
            'items' => [
                ['id_bahan' => $bahan->id_bahan, 'jumlah' => 500, 'harga_satuan' => 120],
            ],
        ])->assertRedirect();
        $this->assertEquals(600.0, (float) $bahan->stok()->first()->stok_tersedia);

        $resep = Resep::create(['nama_resep' => 'Resep Bolu', 'hasil_per_resep' => 2]);
        DetailResep::create(['id_resep' => $resep->id_resep, 'id_bahan' => $bahan->id_bahan, 'jumlah' => 200]);

        $produkPo = Produk::create([
            'id_resep' => $resep->id_resep,
            'nama_produk' => 'Bolu PO',
            'slug' => 'bolu-po',
            'harga' => 70000,
            'jenis_penjualan' => Produk::PO,
            'stok_ready' => 0,
            'stok_minimum' => 0,
            'aktif' => true,
        ]);

        $po = PeriodePo::create([
            'id_user' => $this->admin->id,
            'nama' => 'PO Test',
            'tanggal_buka' => now()->subDay()->toDateString(),
            'tanggal_tutup' => now()->addDays(2)->toDateString(),
            'kuota' => 1,
            'status' => PeriodePo::BUKA,
        ]);

        // Customer A pesan 3 pcs (butuh ceil(3/2)=2 batch = 400 gram)
        $this->actingAs($this->customerA)->post('/keranjang', ['id_produk' => $produkPo->id_produk, 'jumlah' => 3]);
        $this->actingAs($this->customerA)->post('/checkout', ['tanggal_ambil' => now()->addDays(3)->toDateString()])->assertRedirect();

        // Customer B ditolak karena kuota = 1 sudah penuh
        $this->actingAs($this->customerB)->post('/keranjang', ['id_produk' => $produkPo->id_produk, 'jumlah' => 1]);
        $this->actingAs($this->customerB)->post('/checkout', ['tanggal_ambil' => now()->addDays(3)->toDateString()])
            ->assertSessionHasErrors('keranjang');

        // Tandai pesanan A dibayar, lalu mulai produksi dua kali (harus memotong 400g sekali saja)
        $pesanan = Pesanan::firstOrFail();
        $pesanan->update(['status' => Pesanan::DIBAYAR]);

        $produksi = Produksi::create([
            'id_po' => $po->id_po,
            'tanggal_produksi' => now()->addDays(2)->toDateString(),
            'status_produksi' => Produksi::RENCANA,
        ]);

        $this->actingAs($this->admin)->post(route('admin.produksi.mulai', $produksi))->assertRedirect();
        $this->actingAs($this->admin)->post(route('admin.produksi.mulai', $produksi))->assertRedirect();

        $this->assertEquals(200.0, (float) $bahan->stok()->first()->stok_tersedia);
        $this->assertSame(Pesanan::DIPROSES, $pesanan->fresh()->status);

        $this->actingAs($this->admin)->post(route('admin.produksi.selesai', $produksi))->assertRedirect();
        $this->assertSame(Pesanan::SIAP_DIAMBIL, $pesanan->fresh()->status);
    }
}
