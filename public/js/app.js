/**
 * TaskFlow – app.js
 * Minimal vanilla JS for interactions
 */

document.addEventListener('DOMContentLoaded', () => {

    // ── Auto-dismiss flash messages after 4 seconds ──────────────
    document.querySelectorAll('.flash').forEach(el => {
        setTimeout(() => {
            el.style.transition = 'opacity .4s';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 400);
        }, 4000);
    });

    // ── Confirm delete on all delete forms (data-confirm attr) ───
    document.querySelectorAll('[data-confirm]').forEach(btn => {
        btn.addEventListener('click', e => {
            if (!confirm(btn.dataset.confirm)) e.preventDefault();
        });
    });

    // ── Highlight active nav link ─────────────────────────────────
    const path = window.location.pathname;
    document.querySelectorAll('.nav-links a').forEach(a => {
        if (a.getAttribute('href') && path.startsWith(a.getAttribute('href')) && a.getAttribute('href') !== '/') {
            a.classList.add('active');
        }
    });

    // ── Live character count for textareas ───────────────────────
    document.querySelectorAll('textarea[maxlength]').forEach(ta => {
        const max = ta.getAttribute('maxlength');
        const counter = document.createElement('small');
        counter.style.alignSelf = 'flex-end';
        counter.textContent = `0 / ${max}`;
        ta.parentNode.appendChild(counter);
        ta.addEventListener('input', () => {
            counter.textContent = `${ta.value.length} / ${max}`;
            counter.style.color = ta.value.length > max * 0.9 ? 'var(--red)' : 'var(--text-muted)';
        });
        // Init on load (edit page)
        counter.textContent = `${ta.value.length} / ${max}`;
    });

    // ── Smooth scroll on anchor links ────────────────────────────
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

});
