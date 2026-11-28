import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Validación visual del lado del cliente. El servidor conserva las reglas finales.
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('form').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!form.checkValidity()) {
                event.preventDefault();
                form.classList.add('client-validated');
                form.querySelector(':invalid')?.focus();
            }
        });
    });
});
