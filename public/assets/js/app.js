/**
 * CareConnect Frontend UX & Chart Helpers
 * - Client-side Bootstrap validation & submit loading states
 * - Auto-dismissing flash alerts
 * - Password visibility toggles & password strength meter
 * - Global Chart.js SaaS styling defaults
 */

document.addEventListener('DOMContentLoaded', () => {
    // 1. Bootstrap form validation + loading spinner state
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

    // 2. Auto-fade dismissible alerts after 6 seconds
    document.querySelectorAll('.alert.alert-dismissible[data-auto-dismiss]').forEach((alertEl) => {
        setTimeout(() => {
            alertEl.classList.remove('show');
            setTimeout(() => alertEl.remove(), 250);
        }, 6000);
    });

    // 3. Generic password visibility toggles ([data-toggle-password])
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-toggle-password');
            const input = document.getElementById(targetId);
            if (!input) return;
            const icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                if (icon) icon.className = 'bi bi-eye-slash';
            } else {
                input.type = 'password';
                if (icon) icon.className = 'bi bi-eye';
            }
        });
    });

    // 4. Registration password strength & match feedback
    const regPass = document.getElementById('regPassword');
    const regConfirm = document.getElementById('regConfirm');
    const strengthFill = document.getElementById('regStrengthFill');
    const strengthLabel = document.getElementById('regStrengthLabel');

    if (regPass && strengthFill && strengthLabel) {
        regPass.addEventListener('input', () => {
            const val = regPass.value;
            let score = 0;
            if (val.length >= 8) score++;
            if (/[A-Z]/.test(val) && /[a-z]/.test(val)) score++;
            if (/\d/.test(val)) score++;
            if (/[^A-Za-z0-9]/.test(val)) score++;

            const levels = [
                { w: '0%',   color: '#CBD5E1', text: 'Enter at least 8 characters' },
                { w: '25%',  color: '#EF4444', text: 'Weak password' },
                { w: '50%',  color: '#F59E0B', text: 'Fair password' },
                { w: '75%',  color: '#0B63CE', text: 'Good password' },
                { w: '100%', color: '#0D9488', text: 'Strong password' },
            ];
            const lvl = val.length === 0 ? levels[0] : levels[Math.max(1, score)];
            strengthFill.style.width = lvl.w;
            strengthFill.style.backgroundColor = lvl.color;
            strengthLabel.textContent = lvl.text;
        });
    }

    if (regPass && regConfirm) {
        const validateMatch = () => {
            if (regConfirm.value !== '' && regConfirm.value !== regPass.value) {
                regConfirm.setCustomValidity('Passwords do not match.');
            } else {
                regConfirm.setCustomValidity('');
            }
        };
        regPass.addEventListener('input', validateMatch);
        regConfirm.addEventListener('input', validateMatch);
    }

    // 5. Apply global SaaS typography & tooltip defaults when Chart.js is loaded
    if (typeof Chart !== 'undefined') {
        Chart.defaults.font.family = '"Inter", system-ui, -apple-system, sans-serif';
        Chart.defaults.color = '#64748B';
        Chart.defaults.plugins.tooltip.backgroundColor = '#0A1F3C';
        Chart.defaults.plugins.tooltip.padding = 10;
        Chart.defaults.plugins.tooltip.cornerRadius = 8;
    }
});
