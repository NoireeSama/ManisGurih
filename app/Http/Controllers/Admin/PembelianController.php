<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\DetailPembelian;
use App\Models\HargaBahan;
use App\Models\PembelianBahan;
use App\Models\Supplier;
use App\Services\Inventory\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembelianController extends Controller
{
    public function index()
    {
        $pembelian = PembelianBahan::with(['supplier', 'user'])->withCount('detail')->latest('id_pembelian')->paginate(15);

        return view('admin.pembelian.index', compact('pembelian'));
    }

    public function create()
    {
        $supplier = Supplier::orderBy('nama_supplier')->get();
        $bahan = BahanBaku::with('stok')->orderBy('nama_bahan')->get();

        return view('admin.pembelian.create', compact('supplier', 'bahan'));
    }

    public function store(Request $request, InventoryService $inventory)
    {
        $data = $request->validate([
            'id_supplier' => ['required', 'integer', 'exists:supplier,id_supplier'],
            'tanggal' => ['required', 'date'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id_bahan' => ['required', 'integer', 'exists:bahan_baku,id_bahan'],
            'items.*.jumlah' => ['required', 'numeric', 'gt:0'],
            'items.*.harga_satuan' => ['required', 'numeric', 'min:0'],
        ], [
            'items.min' => 'Tambahkan minimal 1 item bahan baku.',
        ]);

        $pembelian = DB::transaction(function () use ($data, $request, $inventory) {
            $total = 0.0;
            $baris = [];
            foreach ($data['items'] as $item) {
                $sub = round((float) $item['jumlah'] * (float) $item['harga_satuan'], 2);
                $total += $sub;
                $baris[] = $item + ['subtotal' => $sub];
            }

            $p = PembelianBahan::create([
                'id_user' => $request->user()->id,
                'id_supplier' => $data['id_supplier'],
                'tanggal' => $data['tanggal'],
                'total' => $total,
            ]);

            foreach ($baris as $b) {
                DetailPembelian::create([
                    'id_pembelian' => $p->id_pembelian,
                    'id_bahan' => $b['id_bahan'],
                    'jumlah' => $b['jumlah'],
                    'harga_satuan' => $b['harga_satuan'],
                    'subtotal' => $b['subtotal'],
                ]);

                // Catat harga aktif terbaru dari supplier ini.
                HargaBahan::where('id_bahan', $b['id_bahan'])
                    ->where('id_supplier', $data['id_supplier'])
                    ->where('status_harga', 'aktif')
                    ->update(['status_harga' => 'kedaluwarsa',
                              'tanggal_berakhir' => $data['tanggal']]);
                HargaBahan::create([
                    'id_bahan' => $b['id_bahan'],
                    'id_supplier' => $data['id_supplier'],
                    'harga_satuan' => $b['harga_satuan'],
                    'status_harga' => 'aktif',
                    'tanggal_berlaku' => $data['tanggal'],
                ]);

                $inventory->ubahStokBahan((int) $b['id_bahan'],
                                          (float) $b['jumlah'],
                                          "Pembelian #{$p->id_pembelian}");
            }

            return $p;
        });

        return redirect()->route('admin.pembelian.show', $pembelian)
                         ->with('success', 'Pembelian bahan berhasil dicatat dan stok diperbarui.');
    }

    public function show(PembelianBahan $pembelian)
    {
        $pembelian->load(['supplier', 'user', 'detail.bahan']);

        return view('admin.pembelian.show', compact('pembelian'));
    }
}
