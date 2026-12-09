export function rupiah(value) {
    const n = Math.round(Number(value) || 0);
    return 'Rp ' + n.toLocaleString('id-ID');
}

export function initFormatInputs() {
    document.querySelectorAll('[data-rupiah]').forEach((el) => {
        el.textContent = rupiah(el.dataset.rupiah);
    });
}

