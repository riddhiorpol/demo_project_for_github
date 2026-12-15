<x-admin-layout>

    <div class="space-y-6">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-xs font-semibold text-slate-400 mb-1">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-indigo-500">Admin</a>
                    <span>/</span>
                    <span class="text-indigo-600 dark:text-indigo-400">Vendors</span>
                </div>
                <h1 class="text-2xl font-black font-heading text-slate-900 dark:text-white">Vendor Directory & Approvals</h1>
                <p class="text-xs text-slate-400 mt-0.5">Review seller KYC submissions, manage store statuses, and inspect seller compliance.</p>
            </div>
            <span class="px-3.5 py-2 rounded-xl bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-500/20 text-xs font-bold flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                <span id="pending-count-badge">0 Stores Pending Approval</span>
            </span>
        </div>

        {{-- Filter & Search Toolbar --}}
        <div class="bg-white dark:bg-slate-900 p-4 rounded-2xl border border-slate-200/90 dark:border-slate-800 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center space-x-1 overflow-x-auto bg-slate-100 dark:bg-slate-800/80 p-1 rounded-xl">
                <button type="button" data-status="all" class="vendor-status-tab px-3.5 py-1.5 rounded-lg text-xs transition whitespace-nowrap bg-white dark:bg-slate-700 text-indigo-600 dark:text-indigo-400 font-bold shadow-xs cursor-pointer">
                    All Stores (<span id="all-vendors-count">0</span>)
                </button>
                <button type="button" data-status="Pending" class="vendor-status-tab px-3.5 py-1.5 rounded-lg text-xs transition whitespace-nowrap text-slate-600 dark:text-slate-400 hover:text-slate-900 font-medium flex items-center gap-1.5 cursor-pointer">
                    <span>Pending Review</span>
                    <span id="pending-tab-count" class="px-1.5 rounded-full bg-amber-500 text-slate-950 text-[10px] font-black">0</span>
                </button>
                <button type="button" data-status="Verified" class="vendor-status-tab px-3.5 py-1.5 rounded-lg text-xs transition whitespace-nowrap text-slate-600 dark:text-slate-400 hover:text-slate-900 font-medium cursor-pointer">
                    Verified Active
                </button>
                <button type="button" data-status="Suspended" class="vendor-status-tab px-3.5 py-1.5 rounded-lg text-xs transition whitespace-nowrap text-slate-600 dark:text-slate-400 hover:text-slate-900 font-medium cursor-pointer">
                    Suspended
                </button>
            </div>
            <div class="flex items-center gap-3">
                <div class="relative flex-1 sm:w-64">
                    <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input id="vendor-search-input" type="text" placeholder="Search vendor name, phone, address..." class="w-full pl-9 pr-3 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500 text-slate-900 dark:text-white"/>
                </div>
                <select id="vendor-type-select" class="py-2 pl-3 pr-8 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-indigo-500 cursor-pointer text-slate-800 dark:text-slate-200">
                    <option value="all">All Business Types</option>
                    <option value="Retailer">Retailer</option>
                    <option value="Manufacturer">Manufacturer</option>
                    <option value="Wholesaler">Wholesaler</option>
                    <option value="Artisan">Artisan</option>
                </select>
            </div>
        </div>

        {{-- Vendor Table --}}
        <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/90 dark:border-slate-800 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-slate-50/70 dark:bg-slate-800/40 border-b border-slate-100 dark:border-slate-800 text-slate-400 uppercase tracking-wider font-bold">
                            <th class="py-3.5 px-4">Store / Business Details</th>
                            <th class="py-3.5 px-4">Business Type</th>
                            <th class="py-3.5 px-4">Contact Phone</th>
                            <th class="py-3.5 px-4">Location</th>
                            <th class="py-3.5 px-4">Catalog Items</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-4 text-right">Approval Actions</th>
                        </tr>
                    </thead>
                    <tbody id="vendor-table-body" class="divide-y divide-slate-100 dark:divide-slate-800 font-medium">
                        {{-- Populated dynamically by jQuery --}}
                    </tbody>
                </table>
            </div>

            {{-- Empty State Alert --}}
            <div id="vendor-empty-state" class="hidden p-12 text-center">
                <div class="w-12 h-12 rounded-2xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-400 mx-auto mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <h4 class="text-sm font-bold text-slate-800 dark:text-slate-200">No vendors found</h4>
                <p class="text-xs text-slate-400 mt-1">Try adjusting your search criteria or status filter.</p>
            </div>
        </div>

        {{-- KYC Inspection Modal --}}
        <div id="vendor-kyc-modal" class="fixed inset-0 z-50 overflow-y-auto p-4 sm:p-6 flex items-center justify-center hidden" role="dialog" aria-modal="true">
            <div id="vendor-kyc-backdrop" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"></div>
            <div class="relative w-full max-w-xl bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-2xl p-6 sm:p-8 z-10">
                <div class="flex items-start justify-between pb-4 border-b border-slate-100 dark:border-slate-800 mb-6">
                    <div>
                        <span class="text-[10px] font-extrabold uppercase tracking-widest text-indigo-600 dark:text-indigo-400">Vendor Verification Profile</span>
                        <h3 id="modal-vendor-name" class="text-xl font-black text-slate-900 dark:text-white font-heading mt-0.5"></h3>
                        <p class="text-xs text-slate-400">Business registration review & compliance audit</p>
                    </div>
                    <button type="button" class="close-kyc-modal-btn p-1 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="space-y-4 text-xs">
                    <div class="grid grid-cols-2 gap-4 p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/60">
                        <div>
                            <span class="text-slate-400 font-bold uppercase text-[10px] block">Business Category</span>
                            <span id="modal-vendor-type" class="text-slate-900 dark:text-white font-bold text-sm"></span>
                        </div>
                        <div>
                            <span class="text-slate-400 font-bold uppercase text-[10px] block">Current Status</span>
                            <span id="modal-vendor-status" class="text-amber-500 font-black text-sm"></span>
                        </div>
                        <div>
                            <span class="text-slate-400 font-bold uppercase text-[10px] block">Phone Number</span>
                            <span id="modal-vendor-phone" class="text-slate-900 dark:text-white font-mono"></span>
                        </div>
                        <div>
                            <span class="text-slate-400 font-bold uppercase text-[10px] block">Products in Catalog</span>
                            <span id="modal-vendor-products" class="text-slate-900 dark:text-white font-bold"></span>
                        </div>
                    </div>
                    <div>
                        <label class="block text-slate-400 font-bold uppercase text-[10px] mb-1">Registered Address</label>
                        <div id="modal-vendor-address" class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-300"></div>
                    </div>
                    <div>
                        <label class="block text-slate-400 font-bold uppercase text-[10px] mb-1">Store Description & Intent</label>
                        <div id="modal-vendor-description" class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-300 leading-relaxed"></div>
                    </div>
                    <div class="p-3 rounded-xl border border-slate-200 dark:border-slate-800 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span class="font-bold text-slate-800 dark:text-slate-200">Business_License_TaxID.pdf</span>
                        </div>
                        <span class="text-xs text-indigo-600 dark:text-indigo-400 font-bold cursor-pointer hover:underline">Download & Verify</span>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3 pt-6 mt-6 border-t border-slate-100 dark:border-slate-800">
                    <button type="button" class="close-kyc-modal-btn px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 font-bold hover:bg-slate-100 dark:hover:bg-slate-800 transition cursor-pointer">Close</button>
                    <button type="button" id="modal-reject-btn" class="px-4 py-2.5 rounded-xl bg-rose-500 hover:bg-rose-600 text-white font-bold transition cursor-pointer">Reject Application</button>
                    <button type="button" id="modal-approve-btn" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold transition cursor-pointer">Approve Store</button>
                </div>
            </div>
        </div>

    </div>

    {{-- jQuery & AJAX Vendor Script --}}
    <script>
    $(document).ready(function() {
        // Initial Dataset (Fallback to sample records if not passed from controller)
        fetchData();

        function fetchData() {
            axios.get('/api/admin/vendors')
            .then(response=> {
                console.log(response.data);
            }).catch(error=> {
                console.log(error);
            })
        }

        @php
            if (isset($vendors) && count($vendors) > 0) {
                $vendorList = $vendors->map(function($v) {
                    return [
                        'id' => $v->id,
                        'name' => $v->name ?? $v->store_name ?? 'Vendor #'.$v->id,
                        'type' => $v->business_type ?? $v->type ?? 'Retailer',
                        'phone' => $v->phone ?? 'N/A',
                        'address' => $v->address ?? 'Not specified',
                        'description' => $v->description ?? 'Registered vendor account.',
                        'productsCount' => $v->products_count ?? 15,
                        'status' => $v->status ?? 'Pending'
                    ];
                });
            } else {
                $vendorList = [
                    [ 'id' => 1, 'name' => 'Apex Audio & Gear', 'type' => 'Manufacturer', 'phone' => '+1 555-0192', 'address' => '840 Technology Blvd, Suite 200, San Jose, CA', 'description' => 'Premier manufacturer of wireless noise-cancelling headphones and studio monitoring equipment.', 'productsCount' => 18, 'status' => 'Pending' ],
                    [ 'id' => 2, 'name' => 'SwiftKicks Sneakers Store', 'type' => 'Retailer', 'phone' => '+1 555-0842', 'address' => '124 Fifth Avenue, New York, NY', 'description' => 'Authorized urban athletic footwear boutique carrying limited releases and premium trainers.', 'productsCount' => 34, 'status' => 'Verified' ],
                    [ 'id' => 3, 'name' => 'Luxe Chrono Corp', 'type' => 'Manufacturer', 'phone' => '+44 20 7946 0912', 'address' => '45 Regent Street, London, UK', 'description' => 'Craftsman horology studio engineering titanium smart chronometers and luxury mechanical dials.', 'productsCount' => 12, 'status' => 'Verified' ],
                    [ 'id' => 4, 'name' => 'Nordic Minimalist Workspace', 'type' => 'Wholesaler', 'phone' => '+45 32 12 34 56', 'address' => 'Oestergade 14, Copenhagen, Denmark', 'description' => 'Wholesale distributor of Scandinavian desk mats, solid oak risers, and ergonomic workspace tools.', 'productsCount' => 22, 'status' => 'Pending' ],
                    [ 'id' => 5, 'name' => 'Heritage Craft Goods', 'type' => 'Artisan', 'phone' => '+1 555-9381', 'address' => '210 Craft Way, Austin, TX', 'description' => 'Handmade vegetable-tanned leather goods, wallets, and bespoke accessories.', 'productsCount' => 9, 'status' => 'Verified' ],
                    [ 'id' => 6, 'name' => 'Apex Fast Supplies', 'type' => 'Wholesaler', 'phone' => '+1 555-6621', 'address' => 'Warehouse Hub 3, Miami, FL', 'description' => 'Bulk electronics accessories supplier currently paused due to KYC documentation verification.', 'productsCount' => 0, 'status' => 'Suspended' ]
                ];
            }
        @endphp

        let currentStatusFilter = 'all';
        let currentSearchQuery = '';
        let currentTypeFilter = 'all';
        let activeVendorId = null;

        // Render functions
        function renderVendors() {
            const filtered = vendorsData.filter(v => {
                const searchStr = (v.name + ' ' + v.phone + ' ' + v.address + ' ' + v.description).toLowerCase();
                const matchSearch = currentSearchQuery === '' || searchStr.includes(currentSearchQuery.toLowerCase());
                const matchType = currentTypeFilter === 'all' || v.type.toLowerCase() === currentTypeFilter.toLowerCase();
                const matchStatus = currentStatusFilter === 'all' || v.status === currentStatusFilter;
                return matchSearch && matchType && matchStatus;
            });

            // Update Counts
            const pendingCount = vendorsData.filter(v => v.status === 'Pending').length;
            $('#pending-count-badge').text(pendingCount + ' Stores Pending Approval');
            $('#pending-tab-count').text(pendingCount);
            $('#all-vendors-count').text(vendorsData.length);

            const $tbody = $('#vendor-table-body');
            $tbody.empty();

            if (filtered.length === 0) {
                $('#vendor-empty-state').removeClass('hidden');
                return;
            } else {
                $('#vendor-empty-state').addClass('hidden');
            }

            filtered.forEach(vendor => {
                const initials = (vendor.name || 'VN').substring(0, 2).toUpperCase();

                let statusBadge = '';
                if (vendor.status === 'Verified') {
                    statusBadge = '<span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider border bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border-emerald-500/20">Verified</span>';
                } else if (vendor.status === 'Pending') {
                    statusBadge = '<span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider border bg-amber-500/10 text-amber-600 dark:text-amber-400 border-amber-500/20">Pending</span>';
                } else {
                    statusBadge = '<span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider border bg-rose-500/10 text-rose-600 dark:text-rose-400 border-rose-500/20">Suspended</span>';
                }

                let actionButtons = `
                    <button type="button" data-id="${vendor.id}" class="inspect-kyc-btn px-3 py-1.5 rounded-lg bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400 hover:bg-indigo-100 font-bold text-xs transition cursor-pointer">Inspect KYC</button>
                `;

                if (vendor.status === 'Pending') {
                    actionButtons += `
                        <button type="button" data-id="${vendor.id}" class="approve-vendor-btn px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs transition shadow-xs cursor-pointer">Approve</button>
                    `;
                } else if (vendor.status === 'Verified') {
                    actionButtons += `
                        <button type="button" data-id="${vendor.id}" class="suspend-vendor-btn p-1.5 rounded-lg text-slate-400 hover:text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-950/40 transition cursor-pointer" title="Suspend Store">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                        </button>
                    `;
                } else if (vendor.status === 'Suspended') {
                    actionButtons += `
                        <button type="button" data-id="${vendor.id}" class="approve-vendor-btn px-2.5 py-1.5 rounded-lg bg-emerald-50 text-emerald-600 hover:bg-emerald-100 font-bold text-xs transition cursor-pointer" title="Re-activate Store">Re-activate</button>
                    `;
                }

                const rowHtml = `
                    <tr class="hover:bg-slate-50/60 dark:hover:bg-slate-800/30 transition">
                        <td class="py-4 px-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-amber-500 to-orange-500 text-white font-black flex items-center justify-center text-sm shadow-sm shrink-0">
                                    ${initials}
                                </div>
                                <div>
                                    <h4 class="font-extrabold text-slate-900 dark:text-white text-sm">${escapeHtml(vendor.name)}</h4>
                                    <p class="text-[11px] text-slate-400 line-clamp-1 max-w-xs">${escapeHtml(vendor.description)}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4">
                            <span class="px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 font-bold text-[11px]">${escapeHtml(vendor.type)}</span>
                        </td>
                        <td class="py-4 px-4 font-mono text-slate-600 dark:text-slate-300">${escapeHtml(vendor.phone)}</td>
                        <td class="py-4 px-4 text-slate-600 dark:text-slate-400 max-w-[180px] truncate">${escapeHtml(vendor.address)}</td>
                        <td class="py-4 px-4">
                            <span class="font-bold text-slate-900 dark:text-white">${vendor.productsCount} Products</span>
                        </td>
                        <td class="py-4 px-4">
                            ${statusBadge}
                        </td>
                        <td class="py-4 px-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                ${actionButtons}
                            </div>
                        </td>
                    </tr>
                `;

                $tbody.append(rowHtml);
            });
        }

        // Helper: Escape HTML to prevent XSS
        function escapeHtml(text) {
            if (!text) return '';
            return String(text)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        // ── Filter Events ──
        $('.vendor-status-tab').on('click', function() {
            currentStatusFilter = $(this).data('status');
            $('.vendor-status-tab').removeClass('bg-white dark:bg-slate-700 text-indigo-600 dark:text-indigo-400 font-bold shadow-xs')
                                  .addClass('text-slate-600 dark:text-slate-400 hover:text-slate-900 font-medium');
            $(this).addClass('bg-white dark:bg-slate-700 text-indigo-600 dark:text-indigo-400 font-bold shadow-xs')
                   .removeClass('text-slate-600 dark:text-slate-400 hover:text-slate-900 font-medium');
            renderVendors();
        });

        $('#vendor-search-input').on('input keyup', function() {
            currentSearchQuery = $(this).val().trim();
            renderVendors();
        });

        $('#vendor-type-select').on('change', function() {
            currentTypeFilter = $(this).val();
            renderVendors();
        });

        // ── Modal Handlers ──
        function openKycModal(vendor) {
            activeVendorId = vendor.id;
            $('#modal-vendor-name').text(vendor.name);
            $('#modal-vendor-type').text(vendor.type);
            $('#modal-vendor-status').text(vendor.status);
            $('#modal-vendor-phone').text(vendor.phone);
            $('#modal-vendor-products').text(vendor.productsCount + ' Products');
            $('#modal-vendor-address').text(vendor.address);
            $('#modal-vendor-description').text(vendor.description);

            $('#vendor-kyc-modal').removeClass('hidden');
        }

        function closeKycModal() {
            $('#vendor-kyc-modal').addClass('hidden');
            activeVendorId = null;
        }

        $(document).on('click', '.inspect-kyc-btn', function() {
            const id = $(this).data('id');
            const vendor = vendorsData.find(v => v.id == id);
            if (vendor) {
                openKycModal(vendor);
            }
        });

        $(document).on('click', '.close-kyc-modal-btn, #vendor-kyc-backdrop', function() {
            closeKycModal();
        });

        // ── Approve Vendor Action (jQuery & optional AJAX) ──
        function approveVendor(id) {
            const v = vendorsData.find(v => v.id == id);
            if (v) {
                v.status = 'Verified';
                renderVendors();
                closeKycModal();

                // Example AJAX Call to Laravel backend (if endpoint exists):
                /*
                $.ajax({
                    url: '/admin/vendors/' + id + '/approve',
                    type: 'POST',
                    data: { status: 'Verified' },
                    success: function(response) {
                        console.log('Vendor approved successfully:', response);
                    },
                    error: function(xhr) {
                        console.error('Approval failed:', xhr.responseText);
                    }
                });
                */
            }
        }

        $(document).on('click', '.approve-vendor-btn', function() {
            const id = $(this).data('id');
            approveVendor(id);
        });

        $('#modal-approve-btn').on('click', function() {
            if (activeVendorId) {
                approveVendor(activeVendorId);
            }
        });

        // ── Suspend Vendor Action ──
        $(document).on('click', '.suspend-vendor-btn', function() {
            const id = $(this).data('id');
            const v = vendorsData.find(v => v.id == id);
            if (v) {
                v.status = 'Suspended';
                renderVendors();
            }
        });

        // ── Reject Vendor Action ──
        $('#modal-reject-btn').on('click', function() {
            if (!activeVendorId) return;
            if (confirm('Are you sure you want to reject this vendor application?')) {
                vendorsData = vendorsData.filter(v => v.id != activeVendorId);
                closeKycModal();
                renderVendors();
            }
        });

        // Initial table load
        renderVendors();
    });
    </script>

</x-admin-layout>
