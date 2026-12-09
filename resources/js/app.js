import { initPasswordToggles } from './modules/password-toggle';
import { initModals } from './modules/modal';
import { initConfirmForms } from './modules/confirm';
import { initAlerts } from './modules/alerts';
import { initFormatInputs } from './modules/format';

document.addEventListener('DOMContentLoaded', () => {
    initPasswordToggles();
    initModals();
    initConfirmForms();
    initAlerts();
    initFormatInputs();
});
