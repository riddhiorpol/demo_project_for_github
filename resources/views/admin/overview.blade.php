<x-admin-layout>

    {{-- Welcome Header Banner --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-indigo-900 via-indigo-800 to-purple-900 p-6 sm:p-8 text-white shadow-xl">
        <div class="absolute -right-10 -bottom-10 w-72 h-72 bg-purple-500/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold uppercase tracking-wider bg-white/10 backdrop-blur-md text-indigo-200 border border-white/10 mb-3">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    Live Platform Analytics
                </span>
                <h1 class="text-2xl sm:text-3xl font-black font-heading tracking-tight">Good day, {{ Auth::user()->name ?? 'Administrator' }} 👋</h1>
                <p class="text-sm text-indigo-100/80 mt-1 max-w-xl">
                    Here is what's happening across ShopVerse today. You have <strong class="text-amber-300 underline font-bold">3 vendor applications</strong> waiting for review.
                </p>
            </div>
            <div class="flex items-center gap-3 flex-wrap">
                <a href="{{ route('admin.vendors') }}" class="px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs uppercase tracking-wider shadow-md hover:shadow-amber-500/20 transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Review Vendors (3)</span>
                </a>
                <a href="{{ route('admin.products') }}" class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 backdrop-blur-md text-white font-bold text-xs uppercase tracking-wider border border-white/20 transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>Add New Product</span>
                </a>
            </div>
        </div>
    </div>

    {{-- KPI Stat Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mt-8">
        <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/90 dark:border-slate-800 shadow-xs hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Revenue</span>
                <span class="p-2 rounded-xl bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </div>
            <div class="mt-4 flex items-baseline justify-between">
                <h3 class="text-2xl font-black text-slate-900 dark:text-white">$142,850</h3>
                <span class="text-xs font-bold text-emerald-600">↑ 18.2%</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-1">vs. $120,400 last month</p>
        </div>

        <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/90 dark:border-slate-800 shadow-xs hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Verified Vendors</span>
                <span class="p-2 rounded-xl bg-indigo-500/10 text-indigo-600 dark:text-indigo-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </span>
            </div>
            <div class="mt-4 flex items-baseline justify-between">
                <h3 class="text-2xl font-black text-slate-900 dark:text-white">48 Stores</h3>
                <span class="text-xs font-bold text-emerald-600">↑ 4 new</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-1">3 pending verification</p>
        </div>

        <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/90 dark:border-slate-800 shadow-xs hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Catalog Items</span>
                <span class="p-2 rounded-xl bg-purple-500/10 text-purple-600 dark:text-purple-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </span>
            </div>
            <div class="mt-4 flex items-baseline justify-between">
                <h3 class="text-2xl font-black text-slate-900 dark:text-white">1,248</h3>
                <span class="text-xs font-bold text-slate-500">96.4% in-stock</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-1">12 low stock warnings</p>
        </div>

        <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/90 dark:border-slate-800 shadow-xs hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Orders Fulfilled</span>
                <span class="p-2 rounded-xl bg-amber-500/10 text-amber-600 dark:text-amber-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </span>
            </div>
            <div class="mt-4 flex items-baseline justify-between">
                <h3 class="text-2xl font-black text-slate-900 dark:text-white">3,892</h3>
                <span class="text-xs font-bold text-emerald-600">99.1% rate</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-1">Avg delivery: 2.3 days</p>
        </div>
    </div>

    {{-- Charts --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mt-8">
        <div class="lg:col-span-8 p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200/90 dark:border-slate-800 shadow-xs">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-base font-black text-slate-900 dark:text-white">Revenue & Sales Performance</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Platform growth trajectory for the last 7 months</p>
                </div>
                <span class="inline-flex items-center gap-1.5 text-xs text-indigo-600 dark:text-indigo-400 font-bold">
                    <span class="w-2.5 h-2.5 rounded-full bg-indigo-500"></span> 2026 Sales
                </span>
            </div>
            <div class="relative h-64 w-full">
                <svg class="w-full h-full overflow-visible" viewBox="0 0 700 240" fill="none">
                    <defs>
                        <linearGradient id="chartGradient" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#6366f1" stop-opacity="0.35"/>
                            <stop offset="100%" stop-color="#6366f1" stop-opacity="0.0"/>
                        </linearGradient>
                    </defs>
                    <line x1="0" y1="40" x2="700" y2="40" stroke="#94a3b8" stroke-dasharray="4 4" stroke-opacity="0.15"/>
                    <line x1="0" y1="100" x2="700" y2="100" stroke="#94a3b8" stroke-dasharray="4 4" stroke-opacity="0.15"/>
                    <line x1="0" y1="160" x2="700" y2="160" stroke="#94a3b8" stroke-dasharray="4 4" stroke-opacity="0.15"/>
                    <line x1="0" y1="220" x2="700" y2="220" stroke="#94a3b8" stroke-dasharray="4 4" stroke-opacity="0.15"/>
                    <path d="M 0,180 C 100,160 160,200 240,110 C 320,50 400,120 480,70 C 560,30 620,60 700,20 L 700,240 L 0,240 Z" fill="url(#chartGradient)"/>
                    <path d="M 0,180 C 100,160 160,200 240,110 C 320,50 400,120 480,70 C 560,30 620,60 700,20" stroke="#6366f1" stroke-width="3" stroke-linecap="round"/>
                    <circle cx="240" cy="110" r="5" fill="#6366f1" stroke="#ffffff" stroke-width="2"/>
                    <circle cx="480" cy="70" r="5" fill="#6366f1" stroke="#ffffff" stroke-width="2"/>
                    <circle cx="700" cy="20" r="5" fill="#a855f7" stroke="#ffffff" stroke-width="2"/>
                </svg>
            </div>
            <div class="flex justify-between text-xs font-semibold text-slate-400 mt-4 px-2">
                <span>Jan</span><span>Feb</span><span>Mar</span><span>Apr</span><span>May</span><span>Jun</span><span>Jul</span>
            </div>
        </div>

        <div class="lg:col-span-4 p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200/90 dark:border-slate-800 shadow-xs flex flex-col justify-between">
            <div>
                <h3 class="text-base font-black text-slate-900 dark:text-white">Vendor Distribution</h3>
                <p class="text-xs text-slate-400 mt-0.5">Active stores categorized by business type</p>
                <div class="mt-6 space-y-4">
                    @foreach([['Retailers','42%','20 stores','indigo'],['Manufacturers','28%','14 stores','purple'],['Wholesalers','18%','9 stores','amber'],['Artisans & Importers','12%','5 stores','emerald']] as [$name, $pct, $count, $color])
                    <div>
                        <div class="flex justify-between text-xs font-bold mb-1.5">
                            <span class="text-slate-700 dark:text-slate-300">{{ $name }}</span>
                            <span class="text-{{ $color }}-600 dark:text-{{ $color }}-400">{{ $pct }} ({{ $count }})</span>
                        </div>
                        <div class="w-full h-2 rounded-full bg-slate-100 dark:bg-slate-800 overflow-hidden">
                            <div class="h-full bg-{{ $color }}-{{ $color === 'amber' ? '500' : '600' }} rounded-full" style="width: {{ $pct }}"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="pt-6 border-t border-slate-100 dark:border-slate-800">
                <a href="{{ route('admin.vendors') }}" class="block w-full py-2.5 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-800 dark:text-slate-200 text-xs font-bold transition text-center">
                    Manage All Vendors →
                </a>
            </div>
        </div>
    </div>

    {{-- Recent Vendor Activity Table --}}
    <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200/90 dark:border-slate-800 shadow-xs mt-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-base font-black text-slate-900 dark:text-white">Recent Vendor Influx & Actions</h3>
                <p class="text-xs text-slate-400 mt-0.5">Stores awaiting administrative approval</p>
            </div>
            <a href="{{ route('admin.vendors') }}" class="text-xs font-bold text-indigo-600 dark:text-indigo-400 hover:underline">View Full Directory →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-100 dark:border-slate-800 text-slate-400 uppercase tracking-wider font-bold">
                        <th class="pb-3 px-3">Business Name</th>
                        <th class="pb-3 px-3">Type</th>
                        <th class="pb-3 px-3">Contact</th>
                        <th class="pb-3 px-3">Applied Date</th>
                        <th class="pb-3 px-3">Status</th>
                        <th class="pb-3 px-3 text-right">Quick Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 font-medium">
                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/40 transition">
                        <td class="py-3.5 px-3">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 flex items-center justify-center font-bold text-xs">AP</div>
                                <div>
                                    <span class="font-bold text-slate-900 dark:text-white block">Apex Audio & Gear</span>
                                    <span class="text-[10px] text-slate-400">California, USA</span>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-3">Manufacturer</td>
                        <td class="py-3.5 px-3">+1 555-0192</td>
                        <td class="py-3.5 px-3 text-slate-400">Today, 09:30 AM</td>
                        <td class="py-3.5 px-3"><span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-500/20">Pending Review</span></td>
                        <td class="py-3.5 px-3 text-right">
                            <a href="{{ route('admin.vendors') }}" class="px-3 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold transition">Review KYC</a>
                        </td>
                    </tr>
                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/40 transition">
                        <td class="py-3.5 px-3">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center font-bold text-xs">SN</div>
                                <div>
                                    <span class="font-bold text-slate-900 dark:text-white block">SwiftKicks Sneakers</span>
                                    <span class="text-[10px] text-slate-400">New York, USA</span>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-3">Retailer</td>
                        <td class="py-3.5 px-3">+1 555-0842</td>
                        <td class="py-3.5 px-3 text-slate-400">Yesterday</td>
                        <td class="py-3.5 px-3"><span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">Verified Active</span></td>
                        <td class="py-3.5 px-3 text-right">
                            <a href="{{ route('admin.vendors') }}" class="px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-200 text-xs font-bold transition">View Store</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</x-admin-layout>
