<?php

namespace App\Services\Order;

use App\Models\Produk;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Session;

class CartService
{
    public const KEY = 'keranjang';
    public const MAX_QTY = 99;

    public function raw(): array
    {
        return Session::get(self::KEY, []);
    }

    public function count(): int
    {
        return (int) array_sum($this->raw());
    }

    public function isEmpty(): bool
    {
        return empty($this->raw());
    }

    public function add(Produk $produk, int $jumlah): int
    {
        $cart = $this->raw();
        $qty = min(self::MAX_QTY, ($cart[$produk->id_produk] ?? 0) + max(1, $jumlah));
        $qty = $this->batasi($produk, $qty);
        $cart[$produk->id_produk] = $qty;
        Session::put(self::KEY, $cart);

        return $qty;
    }

    public function update(Produk $produk, int $jumlah): int
    {
        if ($jumlah <= 0) {
            $this->remove($produk);

            return 0;
        }
        $cart = $this->raw();
        $cart[$produk->id_produk] = $this->batasi($produk, min(self::MAX_QTY, $jumlah));
        Session::put(self::KEY, $cart);

        return $cart[$produk->id_produk];
    }

    public function remove(Produk $produk): void
    {
        $cart = $this->raw();
        unset($cart[$produk->id_produk]);
        Session::put(self::KEY, $cart);
    }

    public function clear(): void
    {
        Session::forget(self::KEY);
    }

    private function batasi(Produk $produk, int $qty): int
    {
        return $produk->isReady() ? max(1, min($qty, max(1, $produk->stok_ready))) : $qty;
    }

    public function lines(): Collection
    {
        $raw = $this->raw();
        if (! $raw) {
            return collect();
        }

        $produk = Produk::with('kategori')->whereIn('id_produk', array_keys($raw))->get()->keyBy('id_produk');

        return collect($raw)->map(function ($qty, $id) use ($produk) {
            $p = $produk->get($id);
            if (! $p) {
                return null;
            }
            $pesan = null;
            if (! $p->aktif) {
                $pesan = 'Produk tidak tersedia lagi.';
            } elseif ($p->isReady() && $p->stok_ready < $qty) {
                $pesan = $p->stok_ready > 0 ? "Stok tersisa {$p->stok_ready}." : 'Stok habis.';
            }

            return [
                'produk' => $p,
                'jumlah' => (int) $qty,
                'harga' => (float) $p->harga,
                'subtotal' => (float) $p->harga * $qty,
                'tersedia' => $pesan === null,
                'pesan' => $pesan,
            ];
        })->filter()->values();
    }

    public function total(): float
    {
        return (float) $this->lines()->sum('subtotal');
    }

    public function semuaTersedia(): bool
    {
        return $this->lines()->every(fn ($l) => $l['tersedia']);
    }

    public function adaPreOrder(): bool
    {
        return $this->lines()->contains(fn ($l) => $l['produk']->isPreOrder());
    }
}

