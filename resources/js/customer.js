/**
 * Interaksi antarmuka pelanggan:
 *  - Menu mobile toggle
 *  - Kontrol kuantitas (+/-) pada detail & keranjang
 *  - Midtrans Snap popup pada halaman pembayaran
 */
document.addEventListener('DOMContentLoaded', () => {
    const mobileBtn = document.querySelector('[data-mobile-menu-btn]');
    const mobileNav = document.querySelector('[data-mobile-nav]');
    if (mobileBtn && mobileNav) {
        mobileBtn.addEventListener('click', () => {
            const open = mobileNav.classList.toggle('is-open');
            mobileBtn.setAttribute('aria-expanded', String(open));
        });
    }

    document.querySelectorAll('[data-qty-box]').forEach((box) => {
        const input = box.querySelector('input[type="number"]');
        if (!input) return;
        const min = Number(input.min || 1);
        const max = Number(input.max || 99);

        box.querySelector('[data-qty-minus]')?.addEventListener('click', () => {
            const next = Math.max(min, (Number(input.value) || min) - 1);
            input.value = next;
            if (box.dataset.autoSubmit === 'true') box.closest('form')?.submit();
        });

        box.querySelector('[data-qty-plus]')?.addEventListener('click', () => {
            const next = Math.min(max, (Number(input.value) || min) + 1);
            input.value = next;
            if (box.dataset.autoSubmit === 'true') box.closest('form')?.submit();
        });
    });

    // Midtrans Snap Payment Trigger
    const payBtn = document.querySelector('[data-midtrans-pay]');
    if (payBtn) {
        payBtn.addEventListener('click', async () => {
            const tokenUrl = payBtn.dataset.tokenUrl;
            const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
            const statusBox = document.querySelector('[data-payment-feedback]');
            const sinkronForm = document.querySelector('[data-sinkron-form]');

            payBtn.disabled = true;
            const originalText = payBtn.textContent;
            payBtn.textContent = 'Menyiapkan pembayaran...';

            try {
                const res = await fetch(tokenUrl, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf || '',
                    },
                });
                const body = await res.json();
                if (!res.ok || !body.snap_token) {
                    throw new Error(body.message || 'Gagal menyiapkan pembayaran.');
                }

                if (typeof window.snap === 'undefined') {
                    throw new Error('Skrip Midtrans Snap belum termuat.');
                }

                window.snap.pay(body.snap_token, {
                    onSuccess: () => sinkronForm?.submit(),
                    onPending: () => sinkronForm?.submit(),
                    onError: () => {
                        if (statusBox) {
                            statusBox.className = 'alert alert-error';
                            statusBox.textContent = 'Pembayaran gagal diproses. Silakan coba lagi.';
                            statusBox.classList.remove('is-hidden');
                        }
                    },
                    onClose: () => {
                        payBtn.disabled = false;
                        payBtn.textContent = originalText;
                    },
                });
            } catch (err) {
                if (statusBox) {
                    statusBox.className = 'alert alert-error';
                    statusBox.textContent = err.message || 'Terjadi kesalahan saat menghubungi Midtrans.';
                    statusBox.classList.remove('is-hidden');
                }
                payBtn.disabled = false;
                payBtn.textContent = originalText;
            }
        });
    }
});
