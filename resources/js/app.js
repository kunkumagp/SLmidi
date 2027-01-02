import './bootstrap';

const siteHeader = document.querySelector('.site-header');
const backToTopButton = document.querySelector('[data-back-to-top]');
if (siteHeader) {
    const updateHeaderScrollState = () => {
        const isScrolled = window.scrollY > 10;
        siteHeader.classList.toggle('is-scrolled', isScrolled);

        if (backToTopButton) {
            const showBackToTop = window.scrollY > 200;
            backToTopButton.classList.toggle('is-visible', showBackToTop);
            backToTopButton.setAttribute('aria-hidden', String(!showBackToTop));
            backToTopButton.tabIndex = showBackToTop ? 0 : -1;
        }
    };

    updateHeaderScrollState();
    window.addEventListener('scroll', updateHeaderScrollState, { passive: true });
}

backToTopButton?.addEventListener('click', () => {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    window.scrollTo({ top: 0, behavior: prefersReducedMotion ? 'auto' : 'smooth' });
});

const menuToggle = document.querySelector('[data-menu-toggle]');
const mainNavigation = document.querySelector('[data-main-nav]');

if (menuToggle && mainNavigation) {
    menuToggle.addEventListener('click', () => {
        const isOpen = mainNavigation.classList.toggle('is-open');
        menuToggle.setAttribute('aria-expanded', String(isOpen));
        menuToggle.setAttribute('aria-label', isOpen ? 'Close navigation' : 'Open navigation');
        menuToggle.textContent = isOpen ? '×' : '☰';
    });
}

const themeToggle = document.querySelector('[data-theme-toggle]');
if (themeToggle) {
    let dark = false;
    try {
        dark = window.localStorage.getItem('slmidi-theme') === 'dark';
    } catch {
        dark = false;
    }

    document.body.classList.toggle('dark', dark);
    themeToggle.setAttribute('aria-pressed', String(dark));
    themeToggle.setAttribute('aria-label', dark ? 'Switch to light theme' : 'Switch to dark theme');

    themeToggle.addEventListener('click', () => {
        const isDark = document.body.classList.toggle('dark');
        themeToggle.setAttribute('aria-pressed', String(isDark));
        themeToggle.setAttribute('aria-label', isDark ? 'Switch to light theme' : 'Switch to dark theme');
        try {
            window.localStorage.setItem('slmidi-theme', isDark ? 'dark' : 'light');
        } catch {
            // Theme switching remains available when storage is disabled.
        }
    });
}

document.querySelectorAll('[data-view-switcher]').forEach((switcher) => {
    const viewName = switcher.dataset.viewSwitcher;
    const content = document.querySelector('[data-view-content="' + viewName + '"]');
    const buttons = [...switcher.querySelectorAll('[data-view-value]')];
    const storageKey = 'slmidi-view-' + viewName;

    if (!content || buttons.length === 0) return;

    const setView = (view, persist = true) => {
        const selected = view === 'list' ? 'list' : 'grid';
        content.dataset.viewLayout = selected;
        buttons.forEach((button) => {
            const isSelected = button.dataset.viewValue === selected;
            button.setAttribute('aria-pressed', String(isSelected));
        });
        if (persist) {
            try {
                window.localStorage.setItem(storageKey, selected);
            } catch {
                // The view switch remains available when storage is disabled.
            }
        }
    };

    let savedView = 'grid';
    try {
        savedView = window.localStorage.getItem(storageKey) || 'grid';
    } catch {
        savedView = 'grid';
    }
    setView(savedView, false);
    buttons.forEach((button) => button.addEventListener('click', () => setView(button.dataset.viewValue)));
});

document.querySelectorAll('[data-category-picker]').forEach((picker) => {
    const search = picker.querySelector('[data-category-search]');
    const options = [...picker.querySelectorAll('[data-category-option]')];

    if (!search) return;

    search.addEventListener('input', () => {
        const term = search.value.trim().toLocaleLowerCase();
        options.forEach((option) => {
            option.hidden = term !== '' && !option.dataset.categoryName.includes(term);
        });
    });
});
