/**
 * CareConnect Frontend UX Helpers
 * - Client-side Bootstrap validation
 * - Submit button loading states
 * - Auto-dismissing flash alerts
 */

document.addEventListener('DOMContentLoaded', () => {
    // Enable Bootstrap-style client validation feedback on forms with .needs-validation
    document.querySelectorAll('form.needs-validation').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            } else {
                const submitBtn = form.querySelector('button[type="submit"][data-loading-text]');
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML =
                        '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>' +
                        submitBtn.getAttribute('data-loading-text');
                }
            }
            form.classList.add('was-validated');
        });
    });

    // Auto-fade dismissible alerts after 6 seconds
    document.querySelectorAll('.alert.alert-dismissible[data-auto-dismiss]').forEach((alertEl) => {
        setTimeout(() => {
            alertEl.classList.remove('show');
            setTimeout(() => alertEl.remove(), 250);
        }, 6000);
    });
});
