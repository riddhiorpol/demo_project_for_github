{{-- ============================================================
     ADMIN TOP NAVIGATION BAR PARTIAL
     Usage: @include('admin.partials.navigation')
     Driven by jQuery and Plain JS (No Alpine.js)
     ============================================================ --}}

<header class="h-20 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md border-b border-slate-200 dark:border-slate-800 flex items-center justify-between px-4 sm:px-8 z-30 transition-colors">

    {{-- ── Left: Mobile Toggle & Search ── --}}
    <div class="flex items-center gap-4">
        {{-- Mobile sidebar toggle --}}
        <button
            type="button"
            id="mobile-sidebar-toggle"
            class="lg:hidden p-2 rounded-xl text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition cursor-pointer">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>

        {{-- Quick Search trigger --}}
        <div class="relative hidden sm:block">
            <button
                type="button"
                id="search-modal-trigger"
                class="flex items-center gap-3 w-64 md:w-80 px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-400 text-xs border border-transparent hover:border-slate-200 dark:hover:border-slate-700 transition cursor-pointer">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <span class="flex-1 text-left">Search products, vendors, logs...</span>
                <kbd class="px-1.5 py-0.5 text-[10px] font-mono font-semibold rounded bg-white dark:bg-slate-700 text-slate-500 dark:text-slate-300 border border-slate-200 dark:border-slate-600 shadow-2xs">⌘K</kbd>
            </button>
        </div>
    </div>

    {{-- ── Right: Theme + Notifications + Profile ── --}}
    <div class="flex items-center gap-3">

        {{-- Dark / Light Mode Toggle --}}
        <button
            type="button"
            id="theme-toggle-btn"
            class="p-2.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 transition relative overflow-hidden group cursor-pointer"
            title="Toggle Dark / Light Mode">
            {{-- Sun icon (shown in dark mode) --}}
            <svg id="theme-icon-sun" class="w-5 h-5 text-amber-400 transform group-hover:rotate-45 transition-transform hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
            {{-- Moon icon (shown in light mode) --}}
            <svg id="theme-icon-moon" class="w-5 h-5 text-slate-700 transform group-hover:-rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
            </svg>
        </button>

        {{-- Notifications Dropdown --}}
        <div class="relative" id="notifications-wrapper">
            <button
                type="button"
                id="notification-dropdown-btn"
                class="p-2.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 transition relative cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                <span class="absolute top-2 right-2 w-2 h-2 rounded-full bg-indigo-500 animate-pulse"></span>
            </button>

            <div
                id="notification-dropdown-menu"
                class="hidden absolute right-0 mt-3 w-80 sm:w-96 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-2xl p-4 z-50">

                <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-800">
                    <h4 class="text-sm font-bold text-slate-900 dark:text-white">Admin Alerts</h4>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-indigo-50 dark:bg-indigo-950 text-indigo-600 dark:text-indigo-400">3 unread</span>
                </div>

                <div class="py-2 space-y-2 max-h-72 overflow-y-auto">
                    <div class="p-2.5 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800/60 transition cursor-pointer flex gap-3">
                        <div class="w-8 h-8 rounded-lg bg-amber-500/10 text-amber-500 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-slate-800 dark:text-slate-200">New Vendor Application</p>
                            <p class="text-[11px] text-slate-400 mt-0.5">"ElectroWorld Retail" submitted documents for review.</p>
                            <span class="text-[10px] text-slate-400 mt-1 block">5 minutes ago</span>
                        </div>
                    </div>

                    <div class="p-2.5 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800/60 transition cursor-pointer flex gap-3">
                        <div class="w-8 h-8 rounded-lg bg-rose-500/10 text-rose-500 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-slate-800 dark:text-slate-200">Low Stock Warning</p>
                            <p class="text-[11px] text-slate-400 mt-0.5">Titanium Smart Chrono has only 2 items remaining.</p>
                            <span class="text-[10px] text-slate-400 mt-1 block">35 minutes ago</span>
                        </div>
                    </div>
                </div>

                {{-- Link to History page --}}
                <a href="{{ route('admin.history') }}"
                   class="block w-full mt-2 py-2 text-center text-xs font-bold text-indigo-600 dark:text-indigo-400 hover:underline">
                    View all system history & activity →
                </a>
            </div>
        </div>

        {{-- Divider --}}
        <div class="h-8 w-px bg-slate-200 dark:bg-slate-800 mx-1"></div>

        {{-- Admin Profile pill → links to profile page --}}
        <div class="flex items-center gap-3 pl-1">
            <a href="{{ route('admin.profile') }}" class="flex items-center gap-3 text-left group">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=120&auto=format&fit=crop&q=80"
                         alt="Admin Avatar"
                         class="w-10 h-10 rounded-xl object-cover ring-2 ring-indigo-600/30 group-hover:ring-indigo-600 transition" />
                    <span class="absolute bottom-0 right-0 w-2.5 h-2.5 rounded-full bg-emerald-500 ring-2 ring-white dark:ring-slate-900"></span>
                </div>
                <div class="hidden md:block">
                    <span class="block text-xs font-black text-slate-900 dark:text-white group-hover:text-indigo-600 transition">
                        {{ Auth::user()->name ?? 'Administrator' }}
                    </span>
                    <span class="inline-block px-1.5 py-0.5 text-[9px] font-extrabold uppercase tracking-wider rounded bg-indigo-500/10 text-indigo-600 dark:text-indigo-400">
                        Super Admin
                    </span>
                </div>
            </a>
        </div>

    </div>
</header>

<script>
    // jQuery Notification dropdown handler
    $(document).ready(function() {
        $('#notification-dropdown-btn').on('click', function(e) {
            e.stopPropagation();
            $('#notification-dropdown-menu').toggleClass('hidden');
        });

        $(document).on('click', function(e) {
            if (!$(e.target).closest('#notifications-wrapper').length) {
                $('#notification-dropdown-menu').addClass('hidden');
            }
        });
    });
</script>
