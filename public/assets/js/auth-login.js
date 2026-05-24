/* EventHub — Login Page Scripts (auth-login.js) */

document.addEventListener('DOMContentLoaded', function () {

    const form      = document.getElementById('loginForm');
    const emailInp  = document.getElementById('email');
    const passInp   = document.getElementById('password');
    const submitBtn = form ? form.querySelector('.btn-submit') : null;

    if (!form) return;

    /* ── Submit ───────────────────────────────────────────── */

    form.addEventListener('submit', function (e) {
        clearFieldErrors();

        const valid = validateAll();
        if (!valid) {
            e.preventDefault();
            return;
        }

        // Let CodeIgniter handle the POST; just show loading state
        if (submitBtn) {
            submitBtn.classList.add('loading');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Signing in…';
        }
    });

    /* ── Validation ───────────────────────────────────────── */

    function validateAll() {
        let ok = true;

        const email = emailInp.value.trim();
        if (!email) {
            setError(emailInp, 'Email address is required.');
            ok = false;
        } else if (!validEmail(email)) {
            setError(emailInp, 'Please enter a valid email address.');
            ok = false;
        }

        const pass = passInp.value;
        if (!pass) {
            setError(passInp, 'Password is required.');
            ok = false;
        }

        return ok;
    }

    function validEmail(v) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v);
    }

    /* ── Field Error Helpers ──────────────────────────────── */

    function setError(input, msg) {
        const group = input.closest('.form-group');
        if (!group) return;
        group.classList.add('has-error');

        let span = group.querySelector('.field-error');
        if (!span) {
            span = document.createElement('span');
            span.className = 'field-error';
            group.appendChild(span);
        }
        span.textContent = msg;
    }

    function clearFieldErrors() {
        document.querySelectorAll('.form-group.has-error').forEach(function (g) {
            g.classList.remove('has-error');
            const span = g.querySelector('.field-error');
            if (span) span.remove();
        });
    }

    /* ── Clear error on input ─────────────────────────────── */

    [emailInp, passInp].forEach(function (inp) {
        inp.addEventListener('input', function () {
            const group = this.closest('.form-group');
            if (!group) return;
            group.classList.remove('has-error');
            const span = group.querySelector('.field-error');
            if (span) span.remove();
        });
    });

    /* ── Blur validation ──────────────────────────────────── */

    emailInp.addEventListener('blur', function () {
        const v = this.value.trim();
        if (v && !validEmail(v)) {
            setError(this, 'Please enter a valid email address.');
        }
    });

    /* ── Auto-dismiss flash alerts ────────────────────────── */

    document.querySelectorAll('.alert').forEach(function (el) {
        setTimeout(function () {
            el.style.transition = 'opacity 0.4s ease';
            el.style.opacity = '0';
            setTimeout(function () { el.remove(); }, 400);
        }, 5000);
    });

});