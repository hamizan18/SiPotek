/**
 * SiPotek Interactive Motion & Micro-Interaction Engine
 */
document.addEventListener('DOMContentLoaded', () => {
    // 1. Tactile Ripple Effect on Interactive Buttons & Nav Items
    const rippleSelector = '.sp-btn-primary, .sp-btn-secondary, .sp-btn-danger, .sp-nav-item, .metode-btn, .filter-btn';
    document.addEventListener('pointerdown', (e) => {
        const target = e.target.closest(rippleSelector);
        if (!target || target.disabled) return;

        const rect = target.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const ink = document.createElement('span');
        ink.className = 'sp-ripple-ink';
        ink.style.width = `${size}px`;
        ink.style.height = `${size}px`;
        ink.style.left = `${e.clientX - rect.left - size / 2}px`;
        ink.style.top = `${e.clientY - rect.top - size / 2}px`;

        const isDarkBtn = target.classList.contains('sp-btn-primary') || target.classList.contains('sp-btn-danger');
        ink.style.backgroundColor = isDarkBtn ? 'rgba(255, 255, 255, 0.32)' : 'rgba(13, 148, 136, 0.16)';

        target.appendChild(ink);
        setTimeout(() => ink.remove(), 550);
    });

    // 2. Smooth Submit Button Feedback (spinner + anti double-submit)
    document.querySelectorAll('form').forEach((form) => {
        if (form.method.toLowerCase() === 'get') return;
        form.addEventListener('submit', (e) => {
            if (e.defaultPrevented) return;
            const submitter = e.submitter || form.querySelector('button[type="submit"]');
            if (!submitter || submitter.dataset.noSpinner) return;

            // Preserve submitter name/value via hidden input before disabling
            if (submitter.name && submitter.value) {
                const hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = submitter.name;
                hidden.value = submitter.value;
                form.appendChild(hidden);
            }

            setTimeout(() => {
                submitter.disabled = true;
                submitter.classList.add('opacity-80', 'cursor-wait');
                submitter.innerHTML = `<span class="sp-spinner"></span><span>Memproses...</span>`;
            }, 10);
        });
    });

    // 3. Smooth Count-Up Animation on Dashboard KPI Numbers
    document.querySelectorAll('[data-countup]').forEach((el) => {
        const target = parseFloat(el.dataset.countup) || 0;
        const prefix = el.dataset.prefix || '';
        const suffix = el.dataset.suffix || '';
        const duration = 650;
        const start = performance.now();

        const step = (now) => {
            const progress = Math.min(1, (now - start) / duration);
            const eased = 1 - Math.pow(1 - progress, 3);
            const current = Math.round(target * eased);
            el.textContent = `${prefix}${current.toLocaleString('id-ID')}${suffix}`;
            if (progress < 1) {
                requestAnimationFrame(step);
            }
        };

        requestAnimationFrame(step);
    });

    // 4. Auto-dismiss Toast Flash Notifications
    document.querySelectorAll('[data-sp-toast]').forEach((toast) => {
        const close = () => {
            toast.style.transition = 'opacity 250ms ease, transform 250ms ease';
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(16px)';
            setTimeout(() => toast.remove(), 260);
        };
        const btn = toast.querySelector('[data-toast-close]');
        if (btn) btn.addEventListener('click', close);
        setTimeout(close, 5500);
    });

    // 5. Password Visibility Toggle
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = document.getElementById(btn.dataset.togglePassword);
            if (!input) return;
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            btn.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            const eyeOpen = btn.querySelector('.icon-eye-open');
            const eyeOff = btn.querySelector('.icon-eye-off');
            if (eyeOpen && eyeOff) {
                eyeOpen.classList.toggle('hidden', isHidden);
                eyeOff.classList.toggle('hidden', !isHidden);
            }
        });
    });

    // 6. Animated Popovers (Bell & User Dropdown)
    window.spTogglePopover = (id) => {
        const target = document.getElementById(id);
        if (!target) return;
        const willOpen = target.classList.contains('sp-closed');
        document.querySelectorAll('.sp-popover').forEach((p) => {
            p.classList.remove('sp-open');
            p.classList.add('sp-closed');
        });
        if (willOpen) {
            target.classList.remove('sp-closed');
            target.classList.add('sp-open');
        }
    };

    document.addEventListener('click', (e) => {
        document.querySelectorAll('.sp-popover.sp-open').forEach((p) => {
            if (!p.parentElement.contains(e.target)) {
                p.classList.remove('sp-open');
                p.classList.add('sp-closed');
            }
        });
    });

    // 7. Animated Modal Helpers
    window.spOpenModal = (id) => {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.classList.remove('hidden');
        requestAnimationFrame(() => modal.classList.add('sp-modal-show'));
    };

    window.spCloseModal = (id) => {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.classList.remove('sp-modal-show');
        setTimeout(() => modal.classList.add('hidden'), 170);
    };

    // Close modal on Escape key or backdrop click
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            document.querySelectorAll('.sp-modal-backdrop.sp-modal-show').forEach((m) => {
                window.spCloseModal(m.id);
            });
        }
    });
});
