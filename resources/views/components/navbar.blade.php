{{--
    Navbar Component — exact replica of React Navbar.jsx
    Usage: <x-navbar />
--}}
<nav class="w-full bg-[#f0f2f5] border-b border-gray-200 px-6 py-2 flex items-center justify-between">

    {{-- Left: Logo --}}
    <a href="{{ route('events') }}" class="flex flex-col items-start leading-none group">
        <span class="text-xl font-bold text-[#1e4eb8] mb-0" style="font-family: 'Fredoka', sans-serif;">
            Calendra
        </span>
        <img
            src="{{ asset('images/calendar.png') }}"
            alt="Calendra Logo"
            class="h-8 w-auto -mt-1 transition-transform group-hover:scale-110"
        >
    </a>

    {{-- Middle: Navigation Items --}}
    <div class="flex items-center gap-2">
        {{-- My Events --}}
        <a href="{{ route('events') }}"
           class="flex items-center gap-3 px-6 py-2.5 rounded-full transition-all cursor-pointer {{ request()->routeIs('events') ? 'bg-[#e8f0fe] shadow-sm' : 'hover:bg-gray-100' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
            </svg>
            <span class="text-sm font-bold {{ request()->routeIs('events') ? 'text-black' : 'text-gray-700' }}">My Events</span>
        </a>

        {{-- My Schedule --}}
        <a href="{{ route('schedule') }}"
           class="flex items-center gap-3 px-6 py-2.5 rounded-full transition-all cursor-pointer {{ request()->routeIs('schedule') ? 'bg-[#e8f0fe] shadow-sm' : 'hover:bg-gray-100' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
            </svg>
            <span class="text-sm font-bold {{ request()->routeIs('schedule') ? 'text-black' : 'text-gray-700' }}">My Schedule</span>
        </a>

        {{-- Public Profile --}}
        <a href="{{ route('profile') }}"
           class="flex items-center gap-3 px-6 py-2.5 rounded-full transition-all cursor-pointer {{ request()->routeIs('profile') ? 'bg-[#e8f0fe] shadow-sm' : 'hover:bg-gray-100' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
            </svg>
            <span class="text-sm font-bold {{ request()->routeIs('profile') ? 'text-black' : 'text-gray-700' }}">Public Profile</span>
        </a>
    </div>

    {{-- Right: User dropdown + theme toggle --}}
    <div class="flex items-center gap-3">
        {{-- Theme Toggle --}}
        <x-theme-toggle />

        {{-- User dropdown --}}
        <div class="relative" id="user-dropdown-wrap">
            <button
                id="user-menu-btn"
                onclick="document.getElementById('user-dropdown').classList.toggle('hidden')"
                class="w-9 h-9 rounded-full bg-[#1e4eb8] text-white font-bold text-sm flex items-center justify-center border-2 border-white shadow-sm hover:opacity-90 transition-opacity"
                aria-label="User menu"
            >
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </button>
            <div id="user-dropdown"
                 class="hidden absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-xl border border-gray-100 py-2 z-50">
                <div class="px-4 py-2 border-b border-gray-100">
                    <p class="text-sm font-semibold text-gray-900 truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-500 truncate">{{ auth()->user()->email }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full text-left px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors font-medium">
                        Sign out
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

{{-- Close dropdown when clicking outside --}}
<script>
document.addEventListener('click', function(e) {
    const wrap = document.getElementById('user-dropdown-wrap');
    const dropdown = document.getElementById('user-dropdown');
    if (wrap && !wrap.contains(e.target)) {
        dropdown?.classList.add('hidden');
    }
});
</script>
