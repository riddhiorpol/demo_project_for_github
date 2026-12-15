<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'ShopVerse') }} – Admin Panel</title>

    <!-- Theme initialization (Plain JS - prevents flicker) -->
    <script>
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/1.20.0/axios.min.js" integrity="sha512-OVq+Gfa9PIjbTC0jWOccSFSp/vzkBQ5pMcbHQrNZLl+izmdFmusmAMlX4LT550ivvSnMXMEeG7CxEtjIz6Dn2Q==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=outfit:400,500,600,700,800|inter:300,400,500,600,700&display=swap" rel="stylesheet"/>

    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Inter', system-ui, sans-serif; }
        h1, h2, h3, h4, .font-heading { font-family: 'Outfit', 'Inter', sans-serif; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(148,163,184,.4); border-radius: 9999px; }
        .dark ::-webkit-scrollbar-thumb { background: rgba(71,85,105,.5); }
        ::-webkit-scrollbar-thumb:hover { background: rgba(99,102,241,.6); }
    </style>
</head>

<body class="bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-100 antialiased min-h-screen transition-colors duration-200">

    <div class="flex h-screen overflow-hidden bg-slate-50 dark:bg-slate-950">

        {{-- Mobile sidebar backdrop --}}
        <div id="sidebar-backdrop"
             class="fixed inset-0 z-40 bg-slate-900/60 backdrop-blur-sm lg:hidden hidden transition-opacity duration-300">
        </div>

        {{-- ── SIDEBAR PARTIAL ── --}}
        @include('admin.partials.sidebar')

        {{-- ── MAIN CONTENT AREA ── --}}
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">

            {{-- ── TOP NAVIGATION PARTIAL ── --}}
            @include('admin.partials.navigation')

            {{-- ── PAGE CONTENT (from each module view) ── --}}
            <main class="flex-1 overflow-y-auto p-4 sm:p-8 bg-slate-50/60 dark:bg-slate-950/60">
                <div class="max-w-7xl mx-auto">
                    {{ $slot }}
                </div>
            </main>

        </div>
    </div>

    {{-- ── QUICK SEARCH MODAL (Cmd/Ctrl + K) ── --}}
    <div id="quick-search-modal"
         class="fixed inset-0 z-50 overflow-y-auto p-4 sm:p-6 md:p-20 hidden"
         role="dialog" aria-modal="true">

        <div id="quick-search-backdrop"
             class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity">
        </div>

        <div class="relative mx-auto max-w-xl rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-2xl overflow-hidden z-10 transition-all transform scale-100">

            <div class="relative flex items-center border-b border-slate-100 dark:border-slate-800 px-4">
                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input id="quick-search-input"
                       type="text"
                       placeholder="Search modules, vendors, products, audit logs..."
                       class="w-full border-0 bg-transparent py-4 pl-3 pr-4 text-sm text-slate-900 dark:text-white placeholder-slate-400 focus:ring-0 focus:outline-none"
                       autofocus />
                <button type="button" id="close-search-btn" class="text-xs font-semibold text-slate-400 hover:text-slate-600 px-2 py-1 rounded bg-slate-100 dark:bg-slate-800 cursor-pointer">ESC</button>
            </div>

            {{-- Quick navigation shortcuts (real URLs) --}}
            <div class="p-4 space-y-2">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 px-2">Navigation Shortcuts</p>
                <div class="space-y-1">
                    <a href="{{ route('admin.products') }}"
                       class="flex items-center justify-between p-2 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-semibold text-slate-700 dark:text-slate-300">
                        <span class="flex items-center gap-2">📦 Manage Products & Inventory</span>
                        <span class="text-[10px] text-slate-400">Product Module</span>
                    </a>
                    <a href="{{ route('admin.vendors') }}"
                       class="flex items-center justify-between p-2 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-semibold text-slate-700 dark:text-slate-300">
                        <span class="flex items-center gap-2">🏬 Vendor Verification & Approvals</span>
                        <span class="text-[10px] text-slate-400">Vendor Module</span>
                    </a>
                    <a href="{{ route('admin.history') }}"
                       class="flex items-center justify-between p-2 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-semibold text-slate-700 dark:text-slate-300">
                        <span class="flex items-center gap-2">📜 View Security & Audit Logs</span>
                        <span class="text-[10px] text-slate-400">History Module</span>
                    </a>
                    <a href="{{ route('admin.orders') }}"
                       class="flex items-center justify-between p-2 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-semibold text-slate-700 dark:text-slate-300">
                        <span class="flex items-center gap-2">🛒 Orders & Transactions</span>
                        <span class="text-[10px] text-slate-400">Orders Module</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Global Admin Scripts (jQuery & AJAX Setup) -->
    <script>
        $(document).ready(function () {
            // Set up Laravel CSRF token for all jQuery AJAX requests
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // ── Dark / Light Theme Toggle ──
            function updateThemeIcons() {
                const isDark = $('html').hasClass('dark');
                if (isDark) {
                    $('#theme-icon-sun').removeClass('hidden');
                    $('#theme-icon-moon').addClass('hidden');
                } else {
                    $('#theme-icon-sun').addClass('hidden');
                    $('#theme-icon-moon').removeClass('hidden');
                }
            }
            updateThemeIcons();

            $(document).on('click', '#theme-toggle-btn', function () {
                const isDark = $('html').hasClass('dark');
                if (isDark) {
                    $('html').removeClass('dark');
                    localStorage.setItem('theme', 'light');
                } else {
                    $('html').addClass('dark');
                    localStorage.setItem('theme', 'dark');
                }
                updateThemeIcons();
            });

            // ── Mobile Sidebar Controls ──
            $(document).on('click', '#mobile-sidebar-toggle', function () {
                $('#admin-sidebar').removeClass('-translate-x-full');
                $('#sidebar-backdrop').removeClass('hidden');
            });

            function closeMobileSidebar() {
                $('#admin-sidebar').addClass('-translate-x-full');
                $('#sidebar-backdrop').addClass('hidden');
            }

            $(document).on('click', '#mobile-sidebar-close, #sidebar-backdrop', function () {
                closeMobileSidebar();
            });

            // ── Desktop Sidebar Collapse Toggle ──
            $(document).on('click', '#sidebar-collapse-btn', function () {
                const $sidebar = $('#admin-sidebar');
                const isCollapsed = $sidebar.hasClass('lg:w-20');

                if (isCollapsed) {
                    $sidebar.removeClass('lg:w-20').addClass('lg:w-72');
                    $('.sidebar-text').removeClass('hidden');
                    $('#collapse-icon').removeClass('rotate-180');
                    localStorage.setItem('sidebar-collapsed', 'false');
                } else {
                    $sidebar.removeClass('lg:w-72').addClass('lg:w-20');
                    $('.sidebar-text').addClass('hidden');
                    $('#collapse-icon').addClass('rotate-180');
                    localStorage.setItem('sidebar-collapsed', 'true');
                }
            });

            // Restore collapsed state if saved
            if (localStorage.getItem('sidebar-collapsed') === 'true') {
                $('#admin-sidebar').removeClass('lg:w-72').addClass('lg:w-20');
                $('.sidebar-text').addClass('hidden');
                $('#collapse-icon').addClass('rotate-180');
            }

            // ── Quick Search Modal Controls ──
            function openSearchModal() {
                $('#quick-search-modal').removeClass('hidden');
                setTimeout(() => $('#quick-search-input').focus(), 50);
            }

            function closeSearchModal() {
                $('#quick-search-modal').addClass('hidden');
            }

            $(document).on('click', '#search-modal-trigger', function () {
                openSearchModal();
            });

            $(document).on('click', '#close-search-btn, #quick-search-backdrop', function () {
                closeSearchModal();
            });

            // Global Keydown (ESC and Ctrl+K / Cmd+K)
            $(document).on('keydown', function (e) {
                if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                    e.preventDefault();
                    if ($('#quick-search-modal').hasClass('hidden')) {
                        openSearchModal();
                    } else {
                        closeSearchModal();
                    }
                }
                if (e.key === 'Escape') {
                    closeSearchModal();
                    closeMobileSidebar();
                    $('#notification-dropdown-menu').addClass('hidden');
                }
            });
        });
    </script>

</body>
</html>
