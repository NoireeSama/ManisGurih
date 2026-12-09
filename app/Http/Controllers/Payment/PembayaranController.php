<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Services\Midtrans\MidtransService;
use App\Services\Midtrans\PaymentService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;

class PembayaranController extends Controller
{
    public function __construct(
        private MidtransService $midtrans,
        private PaymentService $payments,
    ) {
    }

    public function show(Pesanan $pesanan)
    {
        Gate::authorize('pay', $pesanan);
        $pesanan->load(['detail.produk', 'transaksi']);
        $transaksi = $pesanan->transaksi;

        return view('customer.pembayaran', [
            'pesanan' => $pesanan,
            'transaksi' => $transaksi,
            'midtransConfigured' => $this->midtrans->isConfigured(),
            'clientKey' => $this->midtrans->clientKey(),
            'snapJsUrl' => $this->midtrans->snapJsUrl(),
        ]);
    }

    /** Hasilkan (atau pakai ulang) Snap token untuk pesanan milik user. */
    public function token(Pesanan $pesanan)
    {
        Gate::authorize('pay', $pesanan);
        $transaksi = $pesanan->transaksi;

        if (! $transaksi || $pesanan->status !== Pesanan::MENUNGGU_PEMBAYARAN) {
            return response()->json(['message' => 'Pesanan ini tidak lagi menunggu pembayaran.'], 422);
        }

        if (! $this->midtrans->isConfigured()) {
            return response()->json([
                'message' => 'Midtrans belum dikonfigurasi. Hubungi admin untuk melengkapi kredensial Midtrans.',
            ], 503);
        }

        if ($transaksi->snap_token) {
            return response()->json(['snap_token' => $transaksi->snap_token]);
        }

        try {
            $token = $this->midtrans->buatSnapToken($pesanan, $transaksi);
            $transaksi->update(['snap_token' => $token]);

            return response()->json(['snap_token' => $token]);
        } catch (\Throwable $e) {
            Log::error('Midtrans: gagal membuat Snap token: ' . $e->getMessage());

            return response()->json(['message' => 'Gagal menghubungi gateway pembayaran. Silakan coba lagi.'], 502);
        }
    }

    /**
     * Cek status pembayaran ke API Midtrans (server-to-server).
     * Tidak pernah mempercayai status dari browser.
     */
    public function sinkron(Pesanan $pesanan)
    {
        Gate::authorize('pay', $pesanan);
        $transaksi = $pesanan->transaksi;

        if (! $transaksi) {
            return back()->with('error', 'Data transaksi tidak ditemukan.');
        }

        if (! $this->midtrans->isConfigured()) {
            return back()->with('error', 'Midtrans belum dikonfigurasi pada server.');
        }

        $hasil = $this->payments->sinkronkan($transaksi);

        return match ($hasil) {
            PaymentService::OK => back()->with('success', 'Status pembayaran berhasil diperbarui.'),
            PaymentService::DUPLIKAT => back()->with('info', 'Status pembayaran sudah terbaru.'),
            PaymentService::TIDAK_DIKENAL => back()->with('warning', 'Transaksi belum tercatat di Midtrans. Silakan klik Bayar Sekarang.'),
            default => back()->with('error', 'Belum dapat memverifikasi status pembayaran ke Midtrans.'),
        };
    }
}
