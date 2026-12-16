(() => {
    const toggle = document.querySelector('[data-menu-toggle]');
    const menu = document.querySelector('[data-mobile-menu]');

    const closeMenu = () => {
        if (!toggle || !menu) return;
        menu.hidden = true;
        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-label', 'Открыть меню');
    };

    if (toggle && menu) {
        toggle.addEventListener('click', () => {
            const willOpen = menu.hidden;
            menu.hidden = !willOpen;
            toggle.setAttribute('aria-expanded', String(willOpen));
            toggle.setAttribute('aria-label', willOpen ? 'Закрыть меню' : 'Открыть меню');
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !menu.hidden) {
                closeMenu();
                toggle.focus();
            }
        });
        document.addEventListener('click', (event) => {
            if (!menu.hidden && !menu.contains(event.target) && !toggle.contains(event.target)) closeMenu();
        });
        window.matchMedia('(min-width: 961px)').addEventListener('change', (event) => {
            if (event.matches) closeMenu();
        });
    }

    document.querySelectorAll('[data-dismiss]').forEach((button) => {
        button.addEventListener('click', () => button.closest('.flash')?.remove());
    });

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm)) event.preventDefault();
        });
    });

    const progress = document.querySelector('[data-scroll-progress]');
    if (progress) {
        let scheduled = false;
        const updateProgress = () => {
            const available = document.documentElement.scrollHeight - window.innerHeight;
            const value = available > 0 ? Math.min(window.scrollY / available, 1) : 0;
            progress.style.transform = `scaleX(${value})`;
            scheduled = false;
        };
        window.addEventListener('scroll', () => {
            if (!scheduled) {
                scheduled = true;
                window.requestAnimationFrame(updateProgress);
            }
        }, { passive: true });
        updateProgress();
    }
})();
