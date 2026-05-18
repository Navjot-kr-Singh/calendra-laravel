{{--
    Theme Toggle Component — replica of React ThemeToggle.jsx
    Usage: <x-theme-toggle />
--}}
<button
    id="theme-toggle-btn"
    aria-label="Toggle theme"
    class="p-2 rounded-full bg-white text-stone-500 hover:bg-stone-100 transition-all duration-200 shadow-sm ring-1 ring-black/5 active:scale-95 flex items-center justify-center"
    style="dark:background:#292524; dark:color:#d6d3d1;"
>
    {{-- Sun icon (shown in dark mode) --}}
    <svg id="icon-sun" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/>
        <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
        <line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/>
        <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>
    </svg>
    {{-- Moon icon (shown in light mode) --}}
    <svg id="icon-moon" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
    </svg>
</button>
