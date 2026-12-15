<x-admin-layout>

    <div class="space-y-6">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-xs font-semibold text-slate-400 mb-1">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-indigo-500">Admin</a>
                    <span>/</span>
                    <span class="text-indigo-600 dark:text-indigo-400">Products</span>
                </div>
                <h1 class="text-2xl font-black font-heading text-slate-900 dark:text-white">Product Catalog & Inventory</h1>
                <p class="text-xs text-slate-400 mt-0.5">Manage master product listings, pricing, and stock alerts.</p>
            </div>
            <button type="button" id="open-add-product-modal" class="px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs uppercase tracking-wider shadow-lg shadow-indigo-600/30 transition flex items-center gap-2 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Add New Product</span>
            </button>
        </div>

        {{-- Filter Toolbar --}}
        <div class="bg-white dark:bg-slate-900 p-4 rounded-2xl border border-slate-200/90 dark:border-slate-800 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center space-x-1 overflow-x-auto bg-slate-100 dark:bg-slate-800/80 p-1 rounded-xl">
                <button type="button" data-filter="all" class="product-filter-tab px-3.5 py-1.5 rounded-lg text-xs transition whitespace-nowrap bg-white dark:bg-slate-700 text-indigo-600 dark:text-indigo-400 font-bold shadow-xs cursor-pointer">
                    All Items (<span id="all-products-count">0</span>)
                </button>
                <button type="button" data-filter="in_stock" class="product-filter-tab px-3.5 py-1.5 rounded-lg text-xs transition whitespace-nowrap text-slate-600 dark:text-slate-400 hover:text-slate-900 font-medium cursor-pointer">
                    Active In-Stock
                </button>
                <button type="button" data-filter="low_stock" class="product-filter-tab px-3.5 py-1.5 rounded-lg text-xs transition whitespace-nowrap text-slate-600 dark:text-slate-400 hover:text-slate-900 font-medium flex items-center gap-1.5 cursor-pointer">
                    <span>⚠️ Low Stock</span>
                    <span id="low-stock-count" class="px-1.5 rounded-full bg-rose-500 text-white text-[10px] font-black">0</span>
                </button>
            </div>
            <div class="flex items-center gap-3">
                <div class="relative flex-1 sm:w-64">
                    <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input id="product-search-input" type="text" placeholder="Search by name, SKU..." class="w-full pl-9 pr-3 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500 text-slate-900 dark:text-white"/>
                </div>
                <select id="product-category-select" class="py-2 pl-3 pr-8 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-indigo-500 cursor-pointer text-slate-800 dark:text-slate-200">
                    <option value="all">All Categories</option>
                    <option value="audio">Audio</option>
                    <option value="wearables">Wearables</option>
                    <option value="footwear">Footwear</option>
                    <option value="accessories">Accessories</option>
                </select>
            </div>
        </div>

        {{-- Products Table --}}
        <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/90 dark:border-slate-800 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-slate-50/70 dark:bg-slate-800/40 border-b border-slate-100 dark:border-slate-800 text-slate-400 uppercase tracking-wider font-bold">
                            <th class="py-3.5 px-4">Product Details</th>
                            <th class="py-3.5 px-4">Category</th>
                            <th class="py-3.5 px-4">Price</th>
                            <th class="py-3.5 px-4">Stock Level</th>
                            <th class="py-3.5 px-4">Vendor</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="product-table-body" class="divide-y divide-slate-100 dark:divide-slate-800 font-medium">
                        {{-- Populated dynamically by jQuery --}}
                    </tbody>
                </table>
            </div>

            {{-- Empty State Alert --}}
            <div id="product-empty-state" class="hidden p-12 text-center">
                <div class="w-12 h-12 rounded-2xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-400 mx-auto mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
                <h4 class="text-sm font-bold text-slate-800 dark:text-slate-200">No products found</h4>
                <p class="text-xs text-slate-400 mt-1">Try adjusting your filters or search keywords.</p>
            </div>

            <div class="p-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs text-slate-400">
                <span>Showing <strong id="product-display-count" class="text-slate-800 dark:text-white">0</strong> items</span>
                <div class="flex items-center space-x-1">
                    <button type="button" class="px-2.5 py-1 rounded bg-slate-100 dark:bg-slate-800 text-slate-400 cursor-not-allowed">Previous</button>
                    <button type="button" class="px-2.5 py-1 rounded bg-indigo-600 text-white font-bold">1</button>
                    <button type="button" class="px-2.5 py-1 rounded bg-slate-100 dark:bg-slate-800 text-slate-600 hover:bg-slate-200 cursor-pointer">Next</button>
                </div>
            </div>
        </div>

        {{-- Add Product Modal --}}
        <div id="add-product-modal" class="fixed inset-0 z-50 overflow-y-auto p-4 sm:p-6 flex items-center justify-center hidden" role="dialog" aria-modal="true">
            <div id="add-product-backdrop" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"></div>
            <div class="relative w-full max-w-2xl bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-2xl overflow-hidden p-6 sm:p-8 z-10">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100 dark:border-slate-800 mb-6">
                    <div>
                        <h3 class="text-xl font-black text-slate-900 dark:text-white font-heading">Add New Master Product</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Frontend prototype form for new inventory item creation.</p>
                    </div>
                    <button type="button" class="close-add-modal-btn p-1 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <form id="add-product-form" class="space-y-4 text-xs">
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Product Title</label>
                        <input type="text" id="new-product-name" required placeholder="e.g. Studio Pro Active Wireless Earbuds" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 focus:ring-2 focus:ring-indigo-500 focus:outline-none text-slate-900 dark:text-white">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Category</label>
                            <select id="new-product-category" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 focus:ring-2 focus:ring-indigo-500 focus:outline-none text-slate-800 dark:text-slate-200">
                                <option value="Audio">Audio</option>
                                <option value="Wearables">Wearables</option>
                                <option value="Footwear">Footwear</option>
                                <option value="Accessories">Accessories</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">SKU Code</label>
                            <input type="text" id="new-product-sku" placeholder="e.g. AUD-EAR-99" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 focus:ring-2 focus:ring-indigo-500 focus:outline-none font-mono text-slate-900 dark:text-white">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Price ($)</label>
                            <input type="number" step="0.01" id="new-product-price" required placeholder="149.99" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 focus:ring-2 focus:ring-indigo-500 focus:outline-none text-slate-900 dark:text-white">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Original Price ($)</label>
                            <input type="number" step="0.01" id="new-product-orig-price" placeholder="199.99" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 focus:ring-2 focus:ring-indigo-500 focus:outline-none text-slate-900 dark:text-white">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Initial Stock</label>
                            <input type="number" id="new-product-stock" required placeholder="50" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 focus:ring-2 focus:ring-indigo-500 focus:outline-none text-slate-900 dark:text-white">
                        </div>
                    </div>
                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100 dark:border-slate-800">
                        <button type="button" class="close-add-modal-btn px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 font-bold hover:bg-slate-100 dark:hover:bg-slate-800 transition cursor-pointer">Cancel</button>
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold uppercase tracking-wider shadow-md transition cursor-pointer">Save Product</button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    {{-- jQuery Product Script --}}
    <script>
    $(document).ready(function() {
        let productsData = [
            { id: 1, name: 'AeroPulse Wireless ANC Headphones', sku: 'AUD-AP-01', category: 'Audio', price: 149.00, originalPrice: 199.00, stock: 24, vendor: 'Apex Audio & Gear', status: 'Published', image: 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=200&auto=format&fit=crop&q=80' },
            { id: 2, name: 'Titanium Smart Chrono 46mm', sku: 'WTC-TC-02', category: 'Wearables', price: 189.00, originalPrice: 240.00, stock: 3, vendor: 'Luxe Chrono Corp', status: 'Published', image: 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=200&auto=format&fit=crop&q=80' },
            { id: 3, name: 'CloudStride Ultra Red Running Shoes', sku: 'SNE-CS-03', category: 'Footwear', price: 135.00, originalPrice: 170.00, stock: 45, vendor: 'SwiftKicks Sneakers', status: 'Published', image: 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=200&auto=format&fit=crop&q=80' },
            { id: 4, name: 'Minimalist Mechanical Desk Mat', sku: 'ACC-DM-04', category: 'Accessories', price: 34.00, originalPrice: 45.00, stock: 68, vendor: 'ShopVerse Official', status: 'Published', image: 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=200&auto=format&fit=crop&q=80' },
            { id: 5, name: 'Studio Monitoring Microphone XLR', sku: 'AUD-SM-05', category: 'Audio', price: 219.00, originalPrice: 250.00, stock: 18, vendor: 'Apex Audio & Gear', status: 'Published', image: 'https://images.unsplash.com/photo-1590658268037-6bf12165a8df?w=200&auto=format&fit=crop&q=80' },
            { id: 6, name: 'Heritage Full-Grain Leather Wallet', sku: 'ACC-HW-06', category: 'Accessories', price: 49.00, originalPrice: 65.00, stock: 32, vendor: 'Heritage Craft Goods', status: 'Published', image: 'https://images.unsplash.com/photo-1627123424574-724758594e93?w=200&auto=format&fit=crop&q=80' }
        ];

        let currentFilter = 'all';
        let currentSearch = '';
        let currentCategory = 'all';

        function renderProducts() {
            const filtered = productsData.filter(p => {
                const searchStr = (p.name + ' ' + p.sku).toLowerCase();
                const matchSearch = currentSearch === '' || searchStr.includes(currentSearch.toLowerCase());
                const matchCategory = currentCategory === 'all' || p.category.toLowerCase() === currentCategory.toLowerCase();
                const matchStock = currentFilter === 'all' || 
                                  (currentFilter === 'in_stock' && p.stock > 5) || 
                                  (currentFilter === 'low_stock' && p.stock <= 5);
                return matchSearch && matchCategory && matchStock;
            });

            // Update Counts
            const lowStockCount = productsData.filter(p => p.stock <= 5).length;
            $('#all-products-count').text(productsData.length);
            $('#low-stock-count').text(lowStockCount);
            $('#product-display-count').text(filtered.length);

            const $tbody = $('#product-table-body');
            $tbody.empty();

            if (filtered.length === 0) {
                $('#product-empty-state').removeClass('hidden');
                return;
            } else {
                $('#product-empty-state').addClass('hidden');
            }

            filtered.forEach(product => {
                const isLow = product.stock <= 5;
                const stockBarColor = isLow ? 'bg-rose-500' : 'bg-emerald-500';
                const stockTextColor = isLow ? 'text-rose-500 font-black' : 'text-slate-700 dark:text-slate-300';
                const stockPercent = Math.min((product.stock / 60) * 100, 100);

                const origPriceHtml = product.originalPrice ? `<span class="text-[10px] text-slate-400 line-through ml-1">$${product.originalPrice.toFixed(2)}</span>` : '';
                const lowBadge = isLow ? `<span class="text-[10px] text-rose-500 font-black uppercase">Low!</span>` : '';

                const rowHtml = `
                    <tr class="hover:bg-slate-50/60 dark:hover:bg-slate-800/30 transition">
                        <td class="py-4 px-4">
                            <div class="flex items-center gap-3">
                                <img src="${product.image}" alt="${escapeHtml(product.name)}" class="w-12 h-12 rounded-xl object-cover ring-1 ring-slate-200 dark:ring-slate-800 shrink-0">
                                <div>
                                    <h4 class="font-extrabold text-slate-900 dark:text-white text-sm line-clamp-1">${escapeHtml(product.name)}</h4>
                                    <span class="text-[11px] text-slate-400 font-mono">SKU: ${escapeHtml(product.sku)}</span>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4 text-slate-600 dark:text-slate-300 font-semibold">${escapeHtml(product.category)}</td>
                        <td class="py-4 px-4">
                            <span class="font-extrabold text-slate-900 dark:text-white">$${product.price.toFixed(2)}</span>
                            ${origPriceHtml}
                        </td>
                        <td class="py-4 px-4 min-w-[130px]">
                            <div class="flex justify-between text-[11px] font-bold mb-1">
                                <span class="${stockTextColor}">${product.stock} units</span>
                                ${lowBadge}
                            </div>
                            <div class="w-full h-1.5 rounded-full bg-slate-100 dark:bg-slate-800 overflow-hidden">
                                <div class="h-full rounded-full transition-all ${stockBarColor}" style="width: ${stockPercent}%"></div>
                            </div>
                        </td>
                        <td class="py-4 px-4 text-slate-600 dark:text-slate-400">${escapeHtml(product.vendor)}</td>
                        <td class="py-4 px-4">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider border bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border-emerald-500/20">${escapeHtml(product.status)}</span>
                        </td>
                        <td class="py-4 px-4 text-right">
                            <div class="flex items-center justify-end gap-1.5">
                                <button type="button" data-id="${product.id}" class="edit-product-btn p-1.5 rounded-lg text-slate-500 hover:text-indigo-600 hover:bg-slate-100 dark:hover:bg-slate-800 transition cursor-pointer" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                <button type="button" data-id="${product.id}" class="delete-product-btn p-1.5 rounded-lg text-slate-500 hover:text-rose-600 hover:bg-slate-100 dark:hover:bg-slate-800 transition cursor-pointer" title="Delete">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;

                $tbody.append(rowHtml);
            });
        }

        function escapeHtml(text) {
            if (!text) return '';
            return String(text).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#039;');
        }

        // ── Filter Controls ──
        $('.product-filter-tab').on('click', function() {
            currentFilter = $(this).data('filter');
            $('.product-filter-tab').removeClass('bg-white dark:bg-slate-700 text-indigo-600 dark:text-indigo-400 font-bold shadow-xs')
                                    .addClass('text-slate-600 dark:text-slate-400 hover:text-slate-900 font-medium');
            $(this).addClass('bg-white dark:bg-slate-700 text-indigo-600 dark:text-indigo-400 font-bold shadow-xs')
                   .removeClass('text-slate-600 dark:text-slate-400 hover:text-slate-900 font-medium');
            renderProducts();
        });

        $('#product-search-input').on('input keyup', function() {
            currentSearch = $(this).val().trim();
            renderProducts();
        });

        $('#product-category-select').on('change', function() {
            currentCategory = $(this).val();
            renderProducts();
        });

        // ── Add Product Modal ──
        function openAddModal() {
            $('#add-product-modal').removeClass('hidden');
            $('#new-product-name').focus();
        }

        function closeAddModal() {
            $('#add-product-modal').addClass('hidden');
            $('#add-product-form')[0].reset();
        }

        $('#open-add-product-modal').on('click', openAddModal);
        $('.close-add-modal-btn, #add-product-backdrop').on('click', closeAddModal);

        $('#add-product-form').on('submit', function(e) {
            e.preventDefault();
            const name = $('#new-product-name').val().trim();
            const category = $('#new-product-category').val();
            const sku = $('#new-product-sku').val().trim() || 'SKU-' + Math.floor(Math.random() * 9000 + 1000);
            const price = parseFloat($('#new-product-price').val()) || 99.00;
            const origPrice = parseFloat($('#new-product-orig-price').val()) || 0;
            const stock = parseInt($('#new-product-stock').val()) || 10;

            productsData.unshift({
                id: Date.now(),
                name: name,
                sku: sku,
                category: category,
                price: price,
                originalPrice: origPrice,
                stock: stock,
                vendor: 'ShopVerse Official',
                status: 'Published',
                image: 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=200&auto=format&fit=crop&q=80'
            });

            closeAddModal();
            renderProducts();
        });

        // ── Edit & Delete Actions ──
        $(document).on('click', '.edit-product-btn', function() {
            const id = $(this).data('id');
            const product = productsData.find(p => p.id == id);
            if (product) {
                alert(`Editing: "${product.name}" (Frontend Mockup)`);
            }
        });

        $(document).on('click', '.delete-product-btn', function() {
            const id = $(this).data('id');
            if (confirm('Are you sure you want to remove this product?')) {
                productsData = productsData.filter(p => p.id != id);
                renderProducts();
            }
        });

        // Initial Load
        renderProducts();
    });
    </script>

</x-admin-layout>
