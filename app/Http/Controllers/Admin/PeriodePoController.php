<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PeriodePo;
use Illuminate\Http\Request;

class PeriodePoController extends Controller
{
    public function index()
    {
        $periode = PeriodePo::with('admin')->latest('id_po')->paginate(12);

        return view('admin.po.index', compact('periode'));
    }

    public function create()
    {
        return view('admin.po.form', ['po' => new PeriodePo(['status' => PeriodePo::BUKA, 'kuota' => 25])]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $data['id_user'] = $request->user()->id;

        PeriodePo::create($data);

        return redirect()->route('admin.po.index')->with('success', 'Periode Pre-Order berhasil dibuat.');
    }

    public function show(PeriodePo $po)
    {
        $po->load(['pesanan.user', 'pesanan.transaksi']);

        return view('admin.po.show', compact('po'));
    }

    public function edit(PeriodePo $po)
    {
        return view('admin.po.form', compact('po'));
    }

    public function update(Request $request, PeriodePo $po)
    {
        $data = $this->validasi($request);
        $po->update($data);

        return redirect()->route('admin.po.index')->with('success', 'Periode Pre-Order berhasil diperbarui.');
    }

    public function tutup(PeriodePo $po)
    {
        $po->update(['status' => PeriodePo::TUTUP]);

        return back()->with('success', 'Periode Pre-Order telah ditutup.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'tanggal_buka' => ['required', 'date'],
            'tanggal_tutup' => ['required', 'date', 'after_or_equal:tanggal_buka'],
            'kuota' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'in:buka,tutup,selesai'],
        ], [
            'tanggal_tutup.after_or_equal' => 'Tanggal tutup harus sama atau setelah tanggal buka.',
        ]);
    }
}
