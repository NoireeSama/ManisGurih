import { rupiah } from './modules/format';

/**
 * Interaksi Admin Panel:
 *  - Drawer sidebar mobile
 *  - Baris dinamis pada form Pembelian Bahan & Resep
 */
document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.querySelector('[data-admin-sidebar]');
    const toggle = document.querySelector('[data-admin-sidebar-toggle]');
    if (sidebar && toggle) {
        toggle.addEventListener('click', () => sidebar.classList.toggle('is-open'));
        document.addEventListener('click', (e) => {
            if (window.innerWidth < 1024 && sidebar.classList.contains('is-open')) {
                if (!sidebar.contains(e.target) && !toggle.contains(e.target)) {
                    sidebar.classList.remove('is-open');
                }
            }
        });
    }

    // Dynamic repeater rows (Resep & Pembelian)
    document.querySelectorAll('[data-repeater]').forEach((wrap) => {
        const list = wrap.querySelector('[data-repeater-list]');
        const tpl = wrap.querySelector('template[data-repeater-template]');
        const addBtn = wrap.querySelector('[data-repeater-add]');
        const totalEl = wrap.querySelector('[data-repeater-total]');
        if (!list || !tpl || !addBtn) return;

        let idx = Number(wrap.dataset.startIndex || list.children.length);

        const recalc = () => {
            if (!totalEl) return;
            let sum = 0;
            list.querySelectorAll('[data-repeater-row]').forEach((row) => {
                const qty = Number(row.querySelector('[data-qty]')?.value || 0);
                const price = Number(row.querySelector('[data-price]')?.value || 0);
                const sub = qty * price;
                const subEl = row.querySelector('[data-subtotal]');
                if (subEl) subEl.textContent = rupiah(sub);
                sum += sub;
            });
            totalEl.textContent = rupiah(sum);
        };

        const bindRow = (row) => {
            row.querySelector('[data-repeater-remove]')?.addEventListener('click', () => {
                if (list.children.length > 1) {
                    row.remove();
                    recalc();
                }
            });
            row.querySelectorAll('input').forEach((inp) => inp.addEventListener('input', recalc));
        };

        list.querySelectorAll('[data-repeater-row]').forEach(bindRow);
        recalc();

        addBtn.addEventListener('click', () => {
            const html = tpl.innerHTML.replace(/__INDEX__/g, String(idx++));
            const temp = document.createElement('tbody');
            temp.innerHTML = html.trim();
            const row = temp.firstElementChild;
            if (row) {
                list.appendChild(row);
                bindRow(row);
                recalc();
            }
        });
    });
});
