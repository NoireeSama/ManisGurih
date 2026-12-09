<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Services\Midtrans\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MidtransNotificationController extends Controller
{
    public function __invoke(Request $request, PaymentService $payments): JsonResponse
    {
        $hasil = $payments->tanganiNotifikasi($request->all());

        return match ($hasil) {
            PaymentService::OK, PaymentService::DUPLIKAT => response()->json(['status' => 'ok']),
            PaymentService::SIGNATURE_SALAH => response()->json(['message' => 'Signature tidak valid'], 403),
            PaymentService::TIDAK_DIKENAL => response()->json(['message' => 'Transaksi tidak ditemukan'], 404),
            PaymentService::JUMLAH_TIDAK_COCOK => response()->json(['message' => 'Nominal tidak sesuai'], 422),
            default => response()->json(['message' => 'Gagal memverifikasi'], 500),
        };
    }
}
