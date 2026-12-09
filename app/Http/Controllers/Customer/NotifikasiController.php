<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class NotifikasiController extends Controller
{
    public function index(Request $request)
    {
        $notifikasi = $request->user()->notifikasi()->with('pesanan')->paginate(15);

        return view('customer.notifikasi', compact('notifikasi'));
    }

    public function baca(Notifikasi $notifikasi)
    {
        Gate::authorize('update', $notifikasi);
        $notifikasi->update(['sudah_dibaca' => true]);

        return back();
    }

    public function bacaSemua(Request $request)
    {
        $request->user()->notifikasi()->where('sudah_dibaca', false)->update(['sudah_dibaca' => true]);

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
