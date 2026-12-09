export function initAlerts() {
    document.querySelectorAll('[data-flash]').forEach((el) => {
        setTimeout(() => el.remove(), 6000);
    });
    document.querySelectorAll('[data-dismiss]').forEach((btn) => {
        btn.addEventListener('click', () => btn.closest('[data-flash], .alert')?.remove());
    });
}

export function toast(message) {
    let stack = document.querySelector('.toast-stack');
    if (!stack) {
        stack = document.createElement('div');
        stack.className = 'toast-stack';
        document.body.appendChild(stack);
    }
    const el = document.createElement('div');
    el.className = 'toast';
    el.textContent = message;
    stack.appendChild(el);
    setTimeout(() => el.remove(), 3500);
}

