<x-admin-layout>

    <div class="space-y-6">

        {{-- Header --}}
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-slate-400 mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-indigo-500">Admin</a>
                <span>/</span>
                <span class="text-indigo-600 dark:text-indigo-400">Orders</span>
            </div>
            <h1 class="text-2xl font-black font-heading text-slate-900 dark:text-white">Orders & Transactions for view order</h1>
            <p class="text-xs text-slate-400 mt-0.5">Monitor fulfillment pipelines, payment statuses, and delivery tracking.</p>
        </div>

        {{-- Summary Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach([
                ['Total Orders','3,892','↑ 12.4% this month','bg-indigo-500/10 text-indigo-600 dark:text-indigo-400','M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z'],
                ['Processing','124','Awaiting fulfillment','bg-amber-500/10 text-amber-600 dark:text-amber-400','M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                ['Completed','3,701','99.1% success rate','bg-emerald-500/10 text-emerald-600 dark:text-emerald-400','M5 13l4 4L19 7'],
                ['Cancelled','67','1.7% cancellation rate','bg-rose-500/10 text-rose-600 dark:text-rose-400','M6 18L18 6M6 6l12 12'],
            ] as [$label, $val, $sub, $iconClass, $path])
            <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/90 dark:border-slate-800 shadow-xs hover:shadow-md transition">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">{{ $label }}</span>
                    <span class="p-2 rounded-xl {{ $iconClass }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $path }}"/></svg>
                    </span>
                </div>
                <h3 class="text-2xl font-black text-slate-900 dark:text-white mt-4">{{ $val }}</h3>
                <p class="text-[11px] text-slate-400 mt-1">{{ $sub }}</p>
            </div>
            @endforeach
        </div>

        {{-- Orders Table --}}
        <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/90 dark:border-slate-800 shadow-xs overflow-hidden">
            <div class="p-5 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                <h3 class="text-base font-black text-slate-900 dark:text-white">Recent Orders</h3>
                <span class="text-xs text-slate-400">Last 30 days</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-slate-50/70 dark:bg-slate-800/40 border-b border-slate-100 dark:border-slate-800 text-slate-400 uppercase tracking-wider font-bold">
                            <th class="py-3.5 px-4">Order ID</th>
                            <th class="py-3.5 px-4">Customer</th>
                            <th class="py-3.5 px-4">Product</th>
                            <th class="py-3.5 px-4">Vendor</th>
                            <th class="py-3.5 px-4">Total</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-4">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800 font-medium">
                        @foreach([
                            ['#ORD-8821','Arjun Mehta','AeroPulse ANC Headphones','Apex Audio & Gear','$149.00','Delivered','Sep 28, 2026','bg-emerald-500/10 text-emerald-600 border-emerald-500/20'],
                            ['#ORD-8820','Sofia Laurent','Titanium Smart Chrono','Luxe Chrono Corp','$189.00','Processing','Sep 28, 2026','bg-amber-500/10 text-amber-600 border-amber-500/20'],
                            ['#ORD-8819','James Walker','CloudStride Ultra Shoes','SwiftKicks Sneakers','$135.00','Delivered','Sep 27, 2026','bg-emerald-500/10 text-emerald-600 border-emerald-500/20'],
                            ['#ORD-8818','Priya Sharma','Leather Wallet Heritage','Heritage Craft Goods','$49.00','Cancelled','Sep 27, 2026','bg-rose-500/10 text-rose-600 border-rose-500/20'],
                            ['#ORD-8817','Chen Wei','Studio Microphone XLR','Apex Audio & Gear','$219.00','Processing','Sep 26, 2026','bg-amber-500/10 text-amber-600 border-amber-500/20'],
                        ] as [$id, $customer, $product, $vendor, $total, $status, $date, $badgeClass])
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/40 transition">
                            <td class="py-3.5 px-4 font-mono font-bold text-indigo-600 dark:text-indigo-400">{{ $id }}</td>
                            <td class="py-3.5 px-4 font-semibold text-slate-900 dark:text-white">{{ $customer }}</td>
                            <td class="py-3.5 px-4 text-slate-600 dark:text-slate-300">{{ $product }}</td>
                            <td class="py-3.5 px-4 text-slate-500">{{ $vendor }}</td>
                            <td class="py-3.5 px-4 font-extrabold text-slate-900 dark:text-white">{{ $total }}</td>
                            <td class="py-3.5 px-4"><span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider border {{ $badgeClass }}">{{ $status }}</span></td>
                            <td class="py-3.5 px-4 text-slate-400">{{ $date }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</x-admin-layout>
