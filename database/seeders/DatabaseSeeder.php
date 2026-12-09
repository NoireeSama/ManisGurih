<?php

namespace Database\Seeders;

use App\Models\BahanBaku;
use App\Models\DetailResep;
use App\Models\Kategori;
use App\Models\PeriodePo;
use App\Models\Produk;
use App\Models\Resep;
use App\Models\Role;
use App\Models\StokBahan;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Roles
        Role::firstOrCreate(['slug' => Role::ADMIN], ['nama_role' => 'Admin']);
        Role::firstOrCreate(['slug' => Role::CUSTOMER], ['nama_role' => 'Pelanggan']);

        // 2. Users (Admin + Pelanggan demo)
        $admin = User::where('email', 'admin@manisgurih.test')->first();
        if (! $admin) {
            $admin = new User([
                'name' => 'Prihatin Setiarini',
                'email' => 'admin@manisgurih.test',
                'phone' => '081234567890',
                'address' => 'Jl. Kaliurang KM 6, Sleman, Yogyakarta',
                'password' => Hash::make('Admin1234!'),
            ]);
            $admin->assignRole(Role::ADMIN);
            $admin->save();
        }

        $customer = User::where('email', 'pelanggan@manisgurih.test')->first();
        if (! $customer) {
            $customer = new User([
                'name' => 'Zaydan Azka',
                'email' => 'pelanggan@manisgurih.test',
                'phone' => '081298765432',
                'address' => 'Jl. Gejayan No. 15, Depok, Sleman',
                'password' => Hash::make('Customer1234!'),
            ]);
            $customer->assignRole(Role::CUSTOMER);
            $customer->save();
        }

        // 3. Kategori
        $kats = collect([
            ['nama_kategori' => 'Bolu', 'slug' => 'bolu'],
            ['nama_kategori' => 'Kue Kering', 'slug' => 'kue-kering'],
            ['nama_kategori' => 'Snack Box', 'slug' => 'snack-box'],
            ['nama_kategori' => 'Kue Tradisional', 'slug' => 'kue-tradisional'],
            ['nama_kategori' => 'Kue Ulang Tahun', 'slug' => 'kue-ulang-tahun'],
        ])->mapWithKeys(fn ($k) => [$k['slug'] => Kategori::firstOrCreate(['slug' => $k['slug']], $k)]);

        // 4. Bahan Baku & Stok
        $bahanData = [
            ['nama_bahan' => 'Tepung Terigu Protein Sedang', 'satuan_default' => 'gram', 'stok' => 15000, 'min' => 3000],
            ['nama_bahan' => 'Gula Pasir Halus', 'satuan_default' => 'gram', 'stok' => 10000, 'min' => 2000],
            ['nama_bahan' => 'Telur Ayam Segar', 'satuan_default' => 'pcs', 'stok' => 120, 'min' => 30],
            ['nama_bahan' => 'Mentega Anchor', 'satuan_default' => 'gram', 'stok' => 5000, 'min' => 1000],
            ['nama_bahan' => 'Keju Cheddar Parut', 'satuan_default' => 'gram', 'stok' => 3000, 'min' => 800],
            ['nama_bahan' => 'Cokelat Bubuk Premium', 'satuan_default' => 'gram', 'stok' => 2000, 'min' => 500],
            ['nama_bahan' => 'Susu Cair Full Cream', 'satuan_default' => 'ml', 'stok' => 6000, 'min' => 1500],
            ['nama_bahan' => 'Selai Nanas Homemade', 'satuan_default' => 'gram', 'stok' => 2500, 'min' => 500],
        ];

        $bahanMap = [];
        foreach ($bahanData as $b) {
            $bahan = BahanBaku::firstOrCreate(
                ['nama_bahan' => $b['nama_bahan']],
                ['satuan_default' => $b['satuan_default']]
            );
            StokBahan::firstOrCreate(
                ['id_bahan' => $bahan->id_bahan],
                [
                    'stok_tersedia' => $b['stok'],
                    'stok_minimum' => $b['min'],
                    'tanggal_update' => now()->toDateString(),
                    'keterangan' => 'Stok awal',
                ]
            );
            $bahanMap[$b['nama_bahan']] = $bahan;
        }

        // 5. Supplier
        Supplier::firstOrCreate(
            ['nama_supplier' => 'Toko Bahan Kue Sumber Rejeki'],
            ['alamat' => 'Jl. Malioboro No. 45, Yogyakarta', 'no_hp' => '082133445566']
        );
        Supplier::firstOrCreate(
            ['nama_supplier' => 'CV Dairy Nusantara'],
            ['alamat' => 'Jl. Magelang KM 8, Sleman', 'no_hp' => '085677889900']
        );

        // 6. Resep
        $resepBoluKeju = Resep::firstOrCreate(
            ['nama_resep' => 'Resep Bolu Keju Susu'],
            ['hasil_per_resep' => 2, 'keterangan' => 'Panggang suhu 170°C selama 40 menit.']
        );
        if ($resepBoluKeju->detail()->count() === 0) {
            DetailResep::insert([
                ['id_resep' => $resepBoluKeju->id_resep, 'id_bahan' => $bahanMap['Tepung Terigu Protein Sedang']->id_bahan, 'jumlah' => 400, 'created_at' => now(), 'updated_at' => now()],
                ['id_resep' => $resepBoluKeju->id_resep, 'id_bahan' => $bahanMap['Gula Pasir Halus']->id_bahan, 'jumlah' => 300, 'created_at' => now(), 'updated_at' => now()],
                ['id_resep' => $resepBoluKeju->id_resep, 'id_bahan' => $bahanMap['Telur Ayam Segar']->id_bahan, 'jumlah' => 8, 'created_at' => now(), 'updated_at' => now()],
                ['id_resep' => $resepBoluKeju->id_resep, 'id_bahan' => $bahanMap['Mentega Anchor']->id_bahan, 'jumlah' => 250, 'created_at' => now(), 'updated_at' => now()],
                ['id_resep' => $resepBoluKeju->id_resep, 'id_bahan' => $bahanMap['Keju Cheddar Parut']->id_bahan, 'jumlah' => 200, 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        $resepNastar = Resep::firstOrCreate(
            ['nama_resep' => 'Resep Nastar Klasik Wisman'],
            ['hasil_per_resep' => 3, 'keterangan' => 'Isian selai nanas homemade, olesan kuning telur.']
        );
        if ($resepNastar->detail()->count() === 0) {
            DetailResep::insert([
                ['id_resep' => $resepNastar->id_resep, 'id_bahan' => $bahanMap['Tepung Terigu Protein Sedang']->id_bahan, 'jumlah' => 500, 'created_at' => now(), 'updated_at' => now()],
                ['id_resep' => $resepNastar->id_resep, 'id_bahan' => $bahanMap['Mentega Anchor']->id_bahan, 'jumlah' => 350, 'created_at' => now(), 'updated_at' => now()],
                ['id_resep' => $resepNastar->id_resep, 'id_bahan' => $bahanMap['Selai Nanas Homemade']->id_bahan, 'jumlah' => 400, 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        // 7. Produk (Ready Stock & Pre-Order)
        $produkList = [
            [
                'nama_produk' => 'Bolu Marmer Cokelat Klasik',
                'slug' => 'bolu-marmer-cokelat-klasik',
                'id_kategori' => $kats['bolu']->id_kategori,
                'id_resep' => $resepBoluKeju->id_resep,
                'harga' => 65000,
                'deskripsi' => 'Bolu lembut dengan motif marmer cokelat premium dan aroma mentega yang harum.',
                'jenis_penjualan' => Produk::READY,
                'stok_ready' => 12,
                'stok_minimum' => 3,
                'aktif' => true,
            ],
            [
                'nama_produk' => 'Bolu Keju Susu Lumer',
                'slug' => 'bolu-keju-susu-lumer',
                'id_kategori' => $kats['bolu']->id_kategori,
                'id_resep' => $resepBoluKeju->id_resep,
                'harga' => 75000,
                'deskripsi' => 'Bolu panggang lembut bertabur keju cheddar melimpah, favorit keluarga.',
                'jenis_penjualan' => Produk::PO,
                'stok_ready' => 0,
                'stok_minimum' => 0,
                'aktif' => true,
            ],
            [
                'nama_produk' => 'Nastar Klasik Toples 500g',
                'slug' => 'nastar-klasik-toples-500g',
                'id_kategori' => $kats['kue-kering']->id_kategori,
                'id_resep' => $resepNastar->id_resep,
                'harga' => 115000,
                'deskripsi' => 'Nastar lumer di mulut dengan isian selai nanas homemade tanpa pengawet.',
                'jenis_penjualan' => Produk::PO,
                'stok_ready' => 0,
                'stok_minimum' => 0,
                'aktif' => true,
            ],
            [
                'nama_produk' => 'Kastengel Keju Edam',
                'slug' => 'kastengel-keju-edam',
                'id_kategori' => $kats['kue-kering']->id_kategori,
                'id_resep' => $resepNastar->id_resep,
                'harga' => 120000,
                'deskripsi' => 'Kue kering keju gurih renyah dengan keju edam & cheddar pilihan.',
                'jenis_penjualan' => Produk::READY,
                'stok_ready' => 8,
                'stok_minimum' => 2,
                'aktif' => true,
            ],
            [
                'nama_produk' => 'Paket Snack Box Manis Gurih (Isi 4)',
                'slug' => 'paket-snack-box-manis-gurih-isi-4',
                'id_kategori' => $kats['snack-box']->id_kategori,
                'id_resep' => null,
                'harga' => 25000,
                'deskripsi' => 'Berisi risoles mayo, lemper ayam, kue sus vla vanilla, dan bolu potong.',
                'jenis_penjualan' => Produk::PO,
                'stok_ready' => 0,
                'stok_minimum' => 0,
                'aktif' => true,
            ],
            [
                'nama_produk' => 'Risoles Ragout Ayam Spesial (Box 6)',
                'slug' => 'risoles-ragout-ayam-spesial-box-6',
                'id_kategori' => $kats['kue-tradisional']->id_kategori,
                'id_resep' => null,
                'harga' => 42000,
                'deskripsi' => 'Risoles goreng renyah dengan isian ragout ayam kampung creamy.',
                'jenis_penjualan' => Produk::READY,
                'stok_ready' => 15,
                'stok_minimum' => 5,
                'aktif' => true,
            ],
        ];

        foreach ($produkList as $p) {
            Produk::firstOrCreate(['slug' => $p['slug']], $p);
        }

        // 8. Periode Pre-Order aktif
        PeriodePo::firstOrCreate(
            ['nama' => 'Batch PO Minggu Ini'],
            [
                'id_user' => $admin->id,
                'tanggal_buka' => now()->subDays(1)->toDateString(),
                'tanggal_tutup' => now()->addDays(5)->toDateString(),
                'kuota' => 30,
                'status' => PeriodePo::BUKA,
            ]
        );
    }
}
