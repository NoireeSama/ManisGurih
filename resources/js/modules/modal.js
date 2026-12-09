export function initModals() {
    document.querySelectorAll('[data-modal-open]').forEach((trigger) => {
        trigger.addEventListener('click', (e) => {
            e.preventDefault();
            const modal = document.querySelector(trigger.dataset.modalOpen);
            if (modal) modal.classList.add('is-open');
        });
    });

    document.querySelectorAll('.modal-backdrop').forEach((backdrop) => {
        backdrop.addEventListener('click', (e) => {
            if (e.target === backdrop || e.target.closest('[data-modal-close]')) {
                backdrop.classList.remove('is-open');
            }
        });
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            document.querySelectorAll('.modal-backdrop.is-open').forEach((m) => m.classList.remove('is-open'));
        }
    });
}

