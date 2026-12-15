<x-admin-layout>

    <div class="space-y-6">

        {{-- Header --}}
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-slate-400 mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-indigo-500">Admin</a>
                <span>/</span>
                <span class="text-indigo-600 dark:text-indigo-400">History</span>
            </div>
            <h1 class="text-2xl font-black font-heading text-slate-900 dark:text-white">History & Audit Logs</h1>
            <p class="text-xs text-slate-400 mt-0.5">Full chronological trail of administrative actions, system events, and security changes.</p>
        </div>

        {{-- Filter Bar --}}
        <div class="bg-white dark:bg-slate-900 p-4 rounded-2xl border border-slate-200/90 dark:border-slate-800 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center space-x-1 bg-slate-100 dark:bg-slate-800/80 p-1 rounded-xl overflow-x-auto">
                @foreach(['All Activity','Vendor Actions','Product Changes','Security Events','System Alerts'] as $filter)
                <button class="px-3.5 py-1.5 rounded-lg text-xs whitespace-nowrap {{ $loop->first ? 'bg-white dark:bg-slate-700 text-indigo-600 dark:text-indigo-400 font-bold shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 font-medium' }}">{{ $filter }}</button>
                @endforeach
            </div>
            <div class="flex items-center gap-2 text-xs text-slate-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span>Sep 28, 2026</span>
            </div>
        </div>

        {{-- Audit Log Timeline --}}
        <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/90 dark:border-slate-800 shadow-xs overflow-hidden">
            <div class="p-5 border-b border-slate-100 dark:border-slate-800">
                <h3 class="text-base font-black text-slate-900 dark:text-white">System Activity Timeline</h3>
            </div>
            <div class="divide-y divide-slate-100 dark:divide-slate-800">
                @foreach([
                    ['bg-emerald-500/10 text-emerald-600','M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z','Vendor Approved: SwiftKicks Sneakers','Admin approved vendor registration and KYC documents. Store is now live.','2 minutes ago','Vendor Action'],
                    ['bg-indigo-500/10 text-indigo-600','M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4','Product Added: AeroPulse ANC Headphones (SKU: AUD-AP-01)','New product listing created and published to catalog by Super Admin.','15 minutes ago','Product Change'],
                    ['bg-amber-500/10 text-amber-600','M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z','Low Stock Alert: Titanium Smart Chrono (3 units remaining)','System auto-generated stock warning for item below threshold.','35 minutes ago','System Alert'],
                    ['bg-rose-500/10 text-rose-600','M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636','Vendor Suspended: Apex Fast Supplies','Vendor suspended pending KYC re-verification after document discrepancy.','1 hour ago','Security Event'],
                    ['bg-purple-500/10 text-purple-600','M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z','Admin Login: Super Admin authenticated from 192.168.1.1','Successful admin session initiated via secure HTTPS connection.','2 hours ago','Security Event'],
                    ['bg-slate-200 text-slate-500','M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z','New Vendor Application: Nordic Minimalist Workspace','Vendor submitted KYC documents and business registration for review.','3 hours ago','Vendor Action'],
                ] as [$iconBg, $iconPath, $title, $desc, $time, $tag])
                <div class="p-5 flex gap-4 hover:bg-slate-50/50 dark:hover:bg-slate-800/30 transition">
                    <div class="shrink-0 w-9 h-9 rounded-xl {{ $iconBg }} flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $iconPath }}"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between gap-4">
                            <p class="text-sm font-bold text-slate-900 dark:text-white">{{ $title }}</p>
                            <span class="shrink-0 text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-500">{{ $tag }}</span>
                        </div>
                        <p class="text-xs text-slate-400 mt-0.5 leading-relaxed">{{ $desc }}</p>
                        <span class="text-[11px] text-slate-400 mt-1 block">{{ $time }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

    </div>

</x-admin-layout>
