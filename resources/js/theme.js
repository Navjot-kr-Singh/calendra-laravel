/**
 * theme.js — Dark/light mode toggle
 * Exact port of React ThemeToggle.jsx
 */

(function () {
    const HTML = document.documentElement;
    const BTN  = document.getElementById('theme-toggle-btn');
    const SUN  = document.getElementById('icon-sun');
    const MOON = document.getElementById('icon-moon');

    // Initialize from localStorage or system preference
    function initTheme() {
        const stored = localStorage.getItem('theme');
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        const isDark = stored === 'dark' || (!stored && prefersDark);
        applyTheme(isDark);
    }

    function applyTheme(isDark) {
        if (isDark) {
            HTML.classList.add('dark');
            SUN?.classList.remove('hidden');
            MOON?.classList.add('hidden');
        } else {
            HTML.classList.remove('dark');
            SUN?.classList.add('hidden');
            MOON?.classList.remove('hidden');
        }
    }

    function toggleTheme() {
        const isDark = HTML.classList.contains('dark');
        const next = !isDark;
        localStorage.setItem('theme', next ? 'dark' : 'light');
        applyTheme(next);
    }

    BTN?.addEventListener('click', toggleTheme);

    initTheme();
})();
