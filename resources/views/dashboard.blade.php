<x-app-layout>
    {{-- 
        ===================================================================
        SHOPVERSE - MODERN E-COMMERCE FRONTEND HOME PAGE
        ===================================================================
        * Frontend UI only with Alpine.js state & Tailwind CSS.
        * Ready for your backend integration: models, controllers, routes.
        * Features: Live search & category filters, interactive hero slider,
          flash sale countdown ticker, reactive cart drawer, quick view modal,
          wishlist counter, coupon system, toast notifications, reviews & footer.
        ===================================================================
    --}}

    <div x-data="ecommerceShop()" x-init="initShop()" @open-vendor-modal.window="vendorModal = true"
        class="min-h-screen bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-100 font-sans selection:bg-indigo-500 selection:text-white pb-20">

        {{-- message printer --}}

        @if (session('message'))
            <x-slot name="message">
                {{ session('message') }}
            </x-slot>
        @endif

        @if ($errors->any())
            <x-slot name="error">
                @foreach ($errors->all() as $error)
                    {{ $error }}
                @endforeach
            </x-slot>
        @endif

        <!-- ================= E-COMMERCE STORE SUB-HEADER ================= -->
        <header
            class="sticky top-0 z-30 bg-white/95 dark:bg-slate-900/95 backdrop-blur-md border-b border-slate-200 dark:border-slate-800 transition-all duration-200 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5">
                <div class="flex items-center justify-between gap-4">

                    <!-- Search Bar with Live Filter & Category Dropdown -->
                    <div class="flex-1 max-w-2xl relative">
                        <div class="relative flex items-center w-full">
                            <div
                                class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>

                            <input type="text" x-model="searchQuery"
                                placeholder="Search products, brands, categories (e.g. 'headphones', 'watch', 'sneakers')..."
                                class="w-full pl-10 pr-24 py-2.5 bg-slate-100 dark:bg-slate-800 text-slate-900 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 rounded-xl text-sm border-none focus:ring-2 focus:ring-indigo-500 transition-all" />

                            <!-- Clear Search Button -->
                            <button x-show="searchQuery.length > 0" @click="searchQuery = ''"
                                class="absolute right-20 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>

                            <!-- Category Dropdown inside Search -->
                            <div class="absolute right-1.5 inset-y-1.5 flex items-center">
                                <select x-model="selectedCategory"
                                    class="h-full py-0 pl-2 pr-7 bg-white dark:bg-slate-700 text-xs font-semibold text-slate-700 dark:text-slate-200 rounded-lg border border-slate-200 dark:border-slate-600 focus:outline-none focus:ring-1 focus:ring-indigo-500 cursor-pointer shadow-sm">
                                    <option value="all">All Items</option>
                                    <option value="audio">Audio</option>
                                    <option value="wearables">Wearables</option>
                                    <option value="footwear">Footwear</option>
                                    <option value="apparel">Apparel</option>
                                    <option value="accessories">Accessories</option>
                                    <option value="workspace">Workspace</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Header Quick Actions (Become as Vendor, Wishlist & Cart Drawer Trigger) -->
                    <div class="flex items-center space-x-2.5 sm:space-x-3">

                        <!-- Become as Vendor Button -->
                        <button type="button" @click="vendorModal = true"
                            class="inline-flex items-center px-3.5 py-2.5 rounded-xl bg-gradient-to-r from-amber-500 via-orange-500 to-amber-600 hover:from-amber-600 hover:to-orange-700 text-white text-xs font-black shadow-md shadow-orange-500/25 hover:shadow-orange-500/40 transition-all duration-150 hover:-translate-y-0.5 group whitespace-nowrap cursor-pointer"
                            title="Become a Vendor on ShopVerse">
                            <svg class="w-4 h-4 mr-1.5 group-hover:rotate-12 transition-transform duration-200"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                            <span>Become as Vendor</span>
                        </button>

                        <!-- Wishlist Trigger -->
                        <button @click="showWishlistModal = true"
                            class="relative p-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 transition duration-150 flex items-center gap-1.5"
                            title="View Wishlist">
                            <svg class="w-5 h-5 text-rose-500" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                            </svg>
                            <span class="hidden md:inline text-xs font-semibold">Wishlist</span>
                            <span x-text="wishlist.length"
                                class="inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-black rounded-full bg-rose-500 text-white min-w-[18px]"></span>
                        </button>

                        <!-- Cart Slide-Over Trigger -->
                        <button @click="cartOpen = true"
                            class="relative px-3.5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white transition duration-150 flex items-center space-x-2.5 shadow-md shadow-indigo-600/20 group"
                            title="Open Cart Drawer">
                            <div class="relative">
                                <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                </svg>
                                <span x-text="cartTotalCount()"
                                    class="absolute -top-2 -right-2 bg-pink-500 text-white text-[10px] font-black w-4 h-4 rounded-full flex items-center justify-center ring-2 ring-white dark:ring-slate-900"></span>
                            </div>
                            <span class="text-xs font-bold hidden sm:inline">
                                $<span x-text="cartSubtotal().toFixed(2)"></span>
                            </span>
                        </button>
                    </div>

                </div>

                <!-- Category Horizontal Quick Pills -->
                <nav
                    class="flex items-center space-x-2 overflow-x-auto py-2.5 mt-2 border-t border-slate-100 dark:border-slate-800 text-xs no-scrollbar">
                    <template x-for="cat in categoryList" :key="cat.id">
                        <button @click="selectedCategory = cat.id"
                            :class="selectedCategory === cat.id ? 'bg-indigo-600 text-white font-bold shadow-sm' :
                                'bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 font-medium'"
                            class="px-3.5 py-1.5 rounded-full whitespace-nowrap transition-all duration-150 flex items-center space-x-1.5">
                            <span x-text="cat.icon"></span>
                            <span x-text="cat.name"></span>
                        </button>
                    </template>
                </nav>

            </div>
        </header>

        <!-- ================= HERO SLIDER & SIDE PROMO CARDS ================= -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

                <!-- Main Carousel Banner (8 Cols) -->
                <div
                    class="lg:col-span-8 relative rounded-3xl overflow-hidden shadow-xl bg-slate-900 min-h-[380px] sm:min-h-[460px] flex items-center">
                    <template x-for="(slide, index) in heroSlides" :key="index">
                        <div x-show="heroIndex === index" x-transition:enter="transition ease-out duration-500"
                            x-transition:enter-start="opacity-0 scale-98" x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-300"
                            x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                            class="absolute inset-0 w-full h-full">
                            <!-- Slide Background Image with Rich Overlay Gradient -->
                            <img :src="slide.image" :alt="slide.title"
                                class="absolute inset-0 w-full h-full object-cover object-center filter brightness-[0.70] scale-105 transform transition duration-1000">
                            <div
                                class="absolute inset-0 bg-gradient-to-r from-slate-950/90 via-slate-900/60 to-transparent">
                            </div>

                            <!-- Slide Content -->
                            <div
                                class="relative z-10 h-full flex flex-col justify-center px-6 sm:px-12 max-w-xl text-white">
                                <span
                                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-indigo-500/80 backdrop-blur-md text-white w-max mb-3">
                                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                    <span x-text="slide.tag"></span>
                                </span>
                                <h1 class="text-3xl sm:text-5xl font-black tracking-tight leading-tight mb-3"
                                    x-text="slide.title"></h1>
                                <p class="text-sm sm:text-base text-slate-200 mb-6 leading-relaxed"
                                    x-text="slide.description"></p>

                                <div class="flex items-center gap-3 sm:gap-4 flex-wrap">
                                    <button @click="scrollToCatalog(); selectedCategory = slide.category"
                                        class="px-6 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-bold shadow-lg shadow-indigo-600/40 hover:shadow-indigo-500/50 hover:translate-y-[-2px] transition-all flex items-center gap-2 group">
                                        <span>Shop Collection</span>
                                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                        </svg>
                                    </button>
                                    <button @click="quickView(products[slide.featuredProductId])"
                                        class="px-5 py-3 rounded-xl bg-white/10 hover:bg-white/20 backdrop-blur-md text-white text-sm font-semibold border border-white/20 transition-all hover:translate-y-[-2px]">
                                        Quick Preview
                                    </button>
                                </div>
                            </div>
                        </div>
                    </template>

                    <!-- Carousel Controls (Prev/Next Arrows) -->
                    <button @click="prevSlide()"
                        class="absolute left-3 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full bg-black/30 hover:bg-black/60 text-white backdrop-blur-sm flex items-center justify-center transition border border-white/10"
                        title="Previous Slide">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>
                    <button @click="nextSlide()"
                        class="absolute right-3 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full bg-black/30 hover:bg-black/60 text-white backdrop-blur-sm flex items-center justify-center transition border border-white/10"
                        title="Next Slide">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>

                    <!-- Slide Navigation Dots -->
                    <div class="absolute bottom-4 left-1/2 -translate-x-1/2 z-20 flex space-x-2">
                        <template x-for="(slide, idx) in heroSlides" :key="idx">
                            <button @click="heroIndex = idx"
                                :class="heroIndex === idx ? 'w-8 bg-indigo-500' : 'w-2.5 bg-white/50 hover:bg-white/80'"
                                class="h-2.5 rounded-full transition-all duration-300"></button>
                        </template>
                    </div>
                </div>

                <!-- Side Promotional Mini Banners (4 Cols) -->
                <div class="lg:col-span-4 flex flex-col sm:flex-row lg:flex-col gap-6 justify-between">

                    <!-- Side Card 1 -->
                    <div
                        class="relative flex-1 rounded-3xl overflow-hidden bg-gradient-to-tr from-slate-900 to-indigo-950 p-6 flex flex-col justify-between text-white shadow-lg group border border-slate-800">
                        <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=600&auto=format&fit=crop&q=80"
                            alt="Titanium Watch"
                            class="absolute right-0 bottom-0 w-44 h-44 object-cover rounded-tl-full opacity-40 group-hover:scale-110 group-hover:opacity-60 transition duration-500" />
                        <div class="relative z-10">
                            <span
                                class="inline-block px-2.5 py-1 rounded-md text-[10px] font-extrabold uppercase tracking-wider bg-rose-500 text-white mb-2">
                                45% DISCOUNT
                            </span>
                            <h3 class="text-xl font-black">Titanium Smart Chrono</h3>
                            <p class="text-xs text-slate-300 mt-1 max-w-[180px]">Next-gen health sensor with 14-day
                                battery life.</p>
                        </div>
                        <div class="relative z-10 pt-4 flex items-center justify-between">
                            <div>
                                <span class="text-lg font-black text-white">$189.00</span>
                                <span class="text-xs text-slate-400 line-through ml-1">$240.00</span>
                            </div>
                            <button @click="quickView(products[1])"
                                class="px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white text-white hover:text-slate-950 text-xs font-bold transition border border-white/20">
                                Quick Look
                            </button>
                        </div>
                    </div>

                    <!-- Side Card 2 -->
                    <div
                        class="relative flex-1 rounded-3xl overflow-hidden bg-gradient-to-tr from-purple-950 via-slate-900 to-slate-900 p-6 flex flex-col justify-between text-white shadow-lg group border border-slate-800">
                        <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600&auto=format&fit=crop&q=80"
                            alt="Performance Sneakers"
                            class="absolute right-0 bottom-0 w-44 h-44 object-cover rounded-tl-full opacity-40 group-hover:scale-110 group-hover:opacity-60 transition duration-500" />
                        <div class="relative z-10">
                            <span
                                class="inline-block px-2.5 py-1 rounded-md text-[10px] font-extrabold uppercase tracking-wider bg-amber-500 text-slate-950 mb-2">
                                TOP SELLER
                            </span>
                            <h3 class="text-xl font-black">CloudStride Ultra Red</h3>
                            <p class="text-xs text-slate-300 mt-1 max-w-[180px]">Engineered for running & everyday
                                street comfort.</p>
                        </div>
                        <div class="relative z-10 pt-4 flex items-center justify-between">
                            <div>
                                <span class="text-lg font-black text-white">$135.00</span>
                                <span class="text-xs text-slate-400 line-through ml-1">$170.00</span>
                            </div>
                            <button @click="quickView(products[2])"
                                class="px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white text-white hover:text-slate-950 text-xs font-bold transition border border-white/20">
                                Quick Look
                            </button>
                        </div>
                    </div>

                </div>

            </div>
        </section>

        <!-- ================= VALUE PROPOSITION / TRUST PERKS ================= -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">

                <div
                    class="bg-white dark:bg-slate-900 p-4 sm:p-5 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm flex items-center space-x-4">
                    <div
                        class="w-12 h-12 rounded-xl bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold">Fast & Free Shipping</h4>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">On all orders over $75</p>
                    </div>
                </div>

                <div
                    class="bg-white dark:bg-slate-900 p-4 sm:p-5 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm flex items-center space-x-4">
                    <div
                        class="w-12 h-12 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold">Buyer Protection</h4>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">100% Genuine Guaranteed</p>
                    </div>
                </div>

                <div
                    class="bg-white dark:bg-slate-900 p-4 sm:p-5 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm flex items-center space-x-4">
                    <div
                        class="w-12 h-12 rounded-xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold">30 Days Returns</h4>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Hassle-free money back</p>
                    </div>
                </div>

                <div
                    class="bg-white dark:bg-slate-900 p-4 sm:p-5 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm flex items-center space-x-4">
                    <div
                        class="w-12 h-12 rounded-xl bg-purple-50 dark:bg-purple-950/60 text-purple-600 dark:text-purple-400 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold">24/7 Dedicated Support</h4>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Direct agent live chat</p>
                    </div>
                </div>

            </div>
        </section>

        <!-- ================= FLASH SALE TICKER & DEALS ================= -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div
                class="bg-gradient-to-r from-rose-900 via-rose-800 to-indigo-900 rounded-3xl p-6 sm:p-8 text-white shadow-xl relative overflow-hidden">
                <!-- Background ambient lights -->
                <div
                    class="absolute -right-20 -top-20 w-80 h-80 bg-rose-500/20 rounded-full blur-3xl pointer-events-none">
                </div>
                <div
                    class="absolute -left-20 -bottom-20 w-80 h-80 bg-indigo-500/20 rounded-full blur-3xl pointer-events-none">
                </div>

                <div
                    class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6 mb-6 pb-6 border-b border-white/10">
                    <div>
                        <div class="flex items-center space-x-2">
                            <span
                                class="px-2.5 py-1 rounded-md bg-rose-500 text-white text-xs font-black uppercase tracking-wider animate-pulse flex items-center gap-1">
                                <span>🔥</span> FLASH DEALS
                            </span>
                            <span class="text-xs text-rose-200">Deals refresh daily</span>
                        </div>
                        <h2 class="text-2xl sm:text-3xl font-black mt-2">Hurry Up! Offer Ends Soon</h2>
                        <p class="text-xs sm:text-sm text-slate-300 mt-1">Grab premium gear at up to 50% discount
                            before timer hits zero.</p>
                    </div>

                    <!-- Live Dynamic Countdown Timer -->
                    <div class="flex items-center space-x-3 text-center">
                        <div
                            class="bg-black/40 backdrop-blur-md border border-white/10 rounded-2xl px-3.5 py-2.5 min-w-[64px]">
                            <span class="text-2xl font-black text-rose-300" x-text="formatTime(timer.hours)">08</span>
                            <span class="block text-[10px] uppercase font-bold text-slate-400 mt-0.5">Hours</span>
                        </div>
                        <span class="text-2xl font-bold text-rose-400">:</span>
                        <div
                            class="bg-black/40 backdrop-blur-md border border-white/10 rounded-2xl px-3.5 py-2.5 min-w-[64px]">
                            <span class="text-2xl font-black text-rose-300"
                                x-text="formatTime(timer.minutes)">42</span>
                            <span class="block text-[10px] uppercase font-bold text-slate-400 mt-0.5">Mins</span>
                        </div>
                        <span class="text-2xl font-bold text-rose-400">:</span>
                        <div
                            class="bg-black/40 backdrop-blur-md border border-white/10 rounded-2xl px-3.5 py-2.5 min-w-[64px]">
                            <span class="text-2xl font-black text-rose-300"
                                x-text="formatTime(timer.seconds)">15</span>
                            <span class="block text-[10px] uppercase font-bold text-slate-400 mt-0.5">Secs</span>
                        </div>
                    </div>
                </div>

                <!-- 3 Exclusive Flash Sale Product Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 relative z-10">
                    <template x-for="item in flashDeals" :key="item.id">
                        <div
                            class="bg-white/10 hover:bg-white/15 backdrop-blur-md border border-white/15 rounded-2xl p-4 transition-all duration-200 flex flex-col justify-between">
                            <div class="relative rounded-xl overflow-hidden mb-3 aspect-[4/3] bg-black/20">
                                <img :src="item.image" :alt="item.name"
                                    class="w-full h-full object-cover transform hover:scale-105 transition duration-300">
                                <span
                                    class="absolute top-2 left-2 px-2 py-0.5 rounded-md bg-rose-500 text-white font-black text-xs"
                                    x-text="item.discount"></span>
                            </div>
                            <div>
                                <h4 class="font-bold text-white text-base line-clamp-1" x-text="item.name"></h4>
                                <div class="flex items-center space-x-2 mt-1">
                                    <span class="text-lg font-black text-rose-300"
                                        x-text="'$' + item.price.toFixed(2)"></span>
                                    <span class="text-xs text-slate-400 line-through"
                                        x-text="'$' + item.originalPrice.toFixed(2)"></span>
                                </div>
                                <!-- Stock Progress Bar -->
                                <div class="mt-3">
                                    <div class="flex justify-between text-[11px] font-semibold text-slate-300 mb-1">
                                        <span>Available: <strong class="text-white" x-text="item.stockLeft"></strong>
                                            left</span>
                                        <span x-text="item.soldCount + ' sold'"></span>
                                    </div>
                                    <div class="w-full h-2 rounded-full bg-white/20 overflow-hidden">
                                        <div class="h-full bg-gradient-to-r from-amber-400 to-rose-400 rounded-full"
                                            :style="'width: ' + item.soldPercentage + '%'"></div>
                                    </div>
                                </div>
                            </div>
                            <button @click="addToCart(item)"
                                class="mt-4 w-full py-2.5 rounded-xl bg-white text-slate-950 hover:bg-rose-50 font-bold text-xs uppercase tracking-wider transition-colors shadow-md flex items-center justify-center gap-2">
                                <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                </svg>
                                <span>Add to Cart</span>
                            </button>
                        </div>
                    </template>
                </div>
            </div>
        </section>

        <!-- ================= CATEGORY TILES GRID ================= -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="flex items-end justify-between mb-6">
                <div>
                    <span
                        class="text-xs font-bold uppercase tracking-wider text-indigo-600 dark:text-indigo-400">Discover
                        Collections</span>
                    <h2 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white mt-1">Shop By Categories
                    </h2>
                </div>
                <button @click="selectedCategory = 'all'; scrollToCatalog()"
                    class="text-xs font-bold text-indigo-600 dark:text-indigo-400 hover:underline flex items-center gap-1">
                    <span>View All Collections</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                <template x-for="cat in featuredCategoryCards" :key="cat.id">
                    <div @click="selectedCategory = cat.category; scrollToCatalog()"
                        class="group relative rounded-2xl overflow-hidden cursor-pointer aspect-square bg-slate-900 shadow-sm hover:shadow-xl transition-all duration-300 border border-slate-200 dark:border-slate-800">
                        <img :src="cat.image" :alt="cat.name"
                            class="w-full h-full object-cover group-hover:scale-110 filter brightness-[0.75] group-hover:brightness-[0.6] transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-900/40 to-transparent">
                        </div>
                        <div class="absolute bottom-3 left-3 right-3 text-white">
                            <span class="text-[11px] font-medium text-indigo-300 block"
                                x-text="cat.itemCount + ' Products'"></span>
                            <h4 class="text-sm font-extrabold group-hover:translate-x-1 transition-transform"
                                x-text="cat.name"></h4>
                        </div>
                    </div>
                </template>
            </div>
        </section>

        <!-- ================= MAIN PRODUCT CATALOG SECTION ================= -->
        <section id="catalog-section" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

            <!-- Filter Bar & Tabs Header -->
            <div
                class="bg-white dark:bg-slate-900 p-4 sm:p-6 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm mb-8">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">

                    <!-- Showcase Tabs (Trending / Best Sellers / New / Sale) -->
                    <div
                        class="flex items-center space-x-1 bg-slate-100 dark:bg-slate-800 p-1.5 rounded-xl self-start md:self-auto overflow-x-auto max-w-full">
                        <button @click="selectedTab = 'all'"
                            :class="selectedTab === 'all' ?
                                'bg-white dark:bg-slate-700 text-indigo-600 dark:text-indigo-400 shadow-sm font-bold' :
                                'text-slate-600 dark:text-slate-300 font-medium hover:text-slate-900'"
                            class="px-4 py-2 rounded-lg text-xs transition duration-150 whitespace-nowrap">
                            All Products
                        </button>
                        <button @click="selectedTab = 'trending'"
                            :class="selectedTab === 'trending' ?
                                'bg-white dark:bg-slate-700 text-indigo-600 dark:text-indigo-400 shadow-sm font-bold' :
                                'text-slate-600 dark:text-slate-300 font-medium hover:text-slate-900'"
                            class="px-4 py-2 rounded-lg text-xs transition duration-150 whitespace-nowrap">
                            🔥 Trending
                        </button>
                        <button @click="selectedTab = 'bestseller'"
                            :class="selectedTab === 'bestseller' ?
                                'bg-white dark:bg-slate-700 text-indigo-600 dark:text-indigo-400 shadow-sm font-bold' :
                                'text-slate-600 dark:text-slate-300 font-medium hover:text-slate-900'"
                            class="px-4 py-2 rounded-lg text-xs transition duration-150 whitespace-nowrap">
                            ⭐ Best Sellers
                        </button>
                        <button @click="selectedTab = 'new'"
                            :class="selectedTab === 'new' ?
                                'bg-white dark:bg-slate-700 text-indigo-600 dark:text-indigo-400 shadow-sm font-bold' :
                                'text-slate-600 dark:text-slate-300 font-medium hover:text-slate-900'"
                            class="px-4 py-2 rounded-lg text-xs transition duration-150 whitespace-nowrap">
                            ✨ New Arrivals
                        </button>
                    </div>

                    <!-- Right Controls: Active Items Count & Sort Filter -->
                    <div class="flex items-center justify-between md:justify-end gap-3">
                        <span class="text-xs text-slate-500 dark:text-slate-400 font-medium">
                            Showing <strong class="text-slate-900 dark:text-white"
                                x-text="filteredProducts().length"></strong> items
                        </span>

                        <div class="flex items-center space-x-2">
                            <span class="text-xs text-slate-400 font-medium hidden sm:inline">Sort by:</span>
                            <select x-model="sortBy"
                                class="py-2 pl-3 pr-8 bg-slate-50 dark:bg-slate-800 text-xs font-semibold text-slate-700 dark:text-slate-200 rounded-xl border border-slate-200 dark:border-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 cursor-pointer">
                                <option value="featured">Featured First</option>
                                <option value="price-low">Price: Low to High</option>
                                <option value="price-high">Price: High to Low</option>
                                <option value="rating">Highest Rated</option>
                            </select>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Products Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <template x-for="product in filteredProducts()" :key="product.id">
                    <div
                        class="group bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/90 dark:border-slate-800 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">

                        <!-- Top Image Container with Badges & Action Buttons -->
                        <div class="relative aspect-square overflow-hidden bg-slate-100 dark:bg-slate-800">

                            <!-- Badges -->
                            <div class="absolute top-3 left-3 z-10 flex flex-col gap-1.5">
                                <template x-if="product.badge">
                                    <span :class="product.badgeColor || 'bg-indigo-600'"
                                        class="px-2.5 py-1 rounded-lg text-white font-extrabold text-[10px] uppercase tracking-wider shadow-sm"
                                        x-text="product.badge"></span>
                                </template>
                                <template x-if="product.originalPrice > product.price">
                                    <span
                                        class="px-2 py-0.5 rounded-lg bg-rose-600 text-white font-black text-[10px] shadow-sm">
                                        -<span
                                            x-text="Math.round(((product.originalPrice - product.price) / product.originalPrice) * 100)"></span>%
                                    </span>
                                </template>
                            </div>

                            <!-- Wishlist Toggle Button -->
                            <button @click="toggleWishlist(product.id)"
                                :class="isWishlisted(product.id) ? 'bg-rose-50 text-rose-500 dark:bg-rose-950/60' :
                                    'bg-white/80 dark:bg-slate-800/80 text-slate-500 hover:text-rose-500'"
                                class="absolute top-3 right-3 z-10 w-9 h-9 rounded-full backdrop-blur-md flex items-center justify-center shadow-md transition-transform duration-200 hover:scale-110 active:scale-95"
                                title="Add to wishlist">
                                <svg class="w-5 h-5" :fill="isWishlisted(product.id) ? 'currentColor' : 'none'"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                </svg>
                            </button>

                            <!-- Product Thumbnail with Hover Zoom -->
                            <img :src="product.image" :alt="product.name"
                                class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500" />

                            <!-- Quick View Overlay Button on Hover -->
                            <div
                                class="absolute inset-x-3 bottom-3 z-10 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <button @click="quickView(product)"
                                    class="w-full py-2.5 rounded-xl bg-white/95 dark:bg-slate-900/95 backdrop-blur-md text-slate-900 dark:text-white text-xs font-bold shadow-lg hover:bg-white transition flex items-center justify-center gap-1.5">
                                    <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <span>Quick View</span>
                                </button>
                            </div>

                        </div>

                        <!-- Product Information Details -->
                        <div class="p-5 flex-1 flex flex-col justify-between">
                            <div>
                                <!-- Category & Star Ratings -->
                                <div class="flex items-center justify-between text-xs mb-1.5">
                                    <span
                                        class="text-indigo-600 dark:text-indigo-400 font-bold uppercase tracking-wider text-[10px]"
                                        x-text="product.categoryName"></span>
                                    <div class="flex items-center space-x-1 text-amber-400">
                                        <span>★</span>
                                        <span class="text-slate-800 dark:text-slate-200 font-bold text-xs"
                                            x-text="product.rating"></span>
                                        <span class="text-slate-400 text-[10px]"
                                            x-text="'(' + product.reviewsCount + ')'"></span>
                                    </div>
                                </div>

                                <!-- Product Title -->
                                <h3 class="font-extrabold text-sm sm:text-base text-slate-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors line-clamp-1"
                                    x-text="product.name"></h3>

                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 line-clamp-2"
                                    x-text="product.description"></p>

                                <!-- Color Swatch Dots -->
                                <template x-if="product.colors && product.colors.length">
                                    <div class="flex items-center space-x-1.5 mt-3">
                                        <template x-for="(color, cIdx) in product.colors" :key="cIdx">
                                            <span
                                                class="w-3.5 h-3.5 rounded-full border border-slate-300 dark:border-slate-700 shadow-xs cursor-pointer hover:scale-125 transition-transform"
                                                :style="'background-color: ' + color"></span>
                                        </template>
                                    </div>
                                </template>
                            </div>

                            <!-- Price & Add to Cart Action -->
                            <div
                                class="pt-4 mt-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between">
                                <div>
                                    <div class="text-lg font-black text-slate-900 dark:text-white"
                                        x-text="'$' + product.price.toFixed(2)"></div>
                                    <template x-if="product.originalPrice > product.price">
                                        <span class="text-xs text-slate-400 line-through"
                                            x-text="'$' + product.originalPrice.toFixed(2)"></span>
                                    </template>
                                </div>

                                <button @click="addToCart(product)"
                                    class="p-2.5 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-indigo-600 hover:text-white text-slate-800 dark:text-slate-200 transition-colors duration-200 flex items-center justify-center shadow-xs"
                                    title="Add to Shopping Cart">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4v16m8-8H4" />
                                    </svg>
                                </button>
                            </div>

                        </div>

                    </div>
                </template>
            </div>

            <!-- Empty State when filter or search has no matches -->
            <div x-show="filteredProducts().length === 0"
                class="text-center py-16 bg-white dark:bg-slate-900 rounded-3xl border border-dashed border-slate-300 dark:border-slate-800 mt-6">
                <div
                    class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-400">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">No products found</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 max-w-sm mx-auto">We couldn't find any items
                    matching your active search or filters. Try adjusting your query.</p>
                <button @click="searchQuery = ''; selectedCategory = 'all'; selectedTab = 'all'"
                    class="mt-4 px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold transition">
                    Reset All Filters
                </button>
            </div>

        </section>

        <!-- ================= BRAND SPOTLIGHT BANNER ================= -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div
                class="relative rounded-3xl overflow-hidden bg-slate-900 text-white shadow-2xl p-8 sm:p-12 lg:p-16 flex flex-col lg:flex-row items-center justify-between gap-10">
                <div class="absolute inset-0 bg-gradient-to-r from-slate-950 via-indigo-950/80 to-transparent z-10">
                </div>
                <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=1200&auto=format&fit=crop&q=80"
                    alt="Aura Sound Pro"
                    class="absolute inset-0 w-full h-full object-cover object-right opacity-45 scale-105" />

                <div class="relative z-20 max-w-xl">
                    <span
                        class="px-3 py-1 rounded-full bg-indigo-500 text-white text-xs font-black uppercase tracking-wider mb-4 inline-block">
                        SPOTLIGHT SHOWCASE
                    </span>
                    <h2 class="text-3xl sm:text-5xl font-black tracking-tight leading-tight">
                        Aura Sound Pro Studio
                    </h2>
                    <p class="text-slate-300 text-sm sm:text-base mt-4 leading-relaxed">
                        Precision-engineered 40mm titanium drivers deliver transcendent acoustics. Featuring 48-hour
                        ultra-low latency playback, active adaptive noise cancellation, and handcrafted vegan memory
                        leather.
                    </p>

                    <div class="grid grid-cols-3 gap-4 my-6 text-center">
                        <div class="bg-white/10 backdrop-blur-md rounded-2xl p-3 border border-white/10">
                            <span class="text-xl sm:text-2xl font-black text-indigo-400">48h</span>
                            <span class="block text-[11px] text-slate-300 mt-0.5">Battery Life</span>
                        </div>
                        <div class="bg-white/10 backdrop-blur-md rounded-2xl p-3 border border-white/10">
                            <span class="text-xl sm:text-2xl font-black text-indigo-400">-42dB</span>
                            <span class="block text-[11px] text-slate-300 mt-0.5">Active ANC</span>
                        </div>
                        <div class="bg-white/10 backdrop-blur-md rounded-2xl p-3 border border-white/10">
                            <span class="text-xl sm:text-2xl font-black text-indigo-400">Hi-Res</span>
                            <span class="block text-[11px] text-slate-300 mt-0.5">Audio Certified</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 flex-wrap">
                        <button @click="quickView(products[0])"
                            class="px-6 py-3.5 rounded-xl bg-white text-slate-950 hover:bg-slate-100 font-extrabold text-sm shadow-xl transition-all hover:scale-105">
                            Experience Aura ($249.00)
                        </button>
                        <button @click="addToCart(products[0])"
                            class="px-5 py-3.5 rounded-xl bg-indigo-600/80 hover:bg-indigo-600 backdrop-blur-md text-white font-bold text-sm border border-indigo-400/30 transition-all">
                            Instant Add to Cart
                        </button>
                    </div>
                </div>

                <div class="relative z-20 hidden lg:block">
                    <div
                        class="w-72 p-6 rounded-3xl bg-white/10 backdrop-blur-xl border border-white/20 shadow-2xl text-center">
                        <div
                            class="w-16 h-16 rounded-full bg-indigo-600 text-white mx-auto flex items-center justify-center text-2xl shadow-lg mb-3">
                            🎧
                        </div>
                        <h4 class="font-black text-lg">Special Launch Pack</h4>
                        <p class="text-xs text-slate-300 mt-1">Includes hard shell traveling case & magnetic
                            gold-plated braided audio cable.</p>
                        <div class="mt-4 pt-4 border-t border-white/15 flex items-center justify-between text-xs">
                            <span class="text-emerald-400 font-bold">In Stock & Ready</span>
                            <span class="text-slate-300">Ships in 24h</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= SOCIAL PROOF / VERIFIED REVIEWS ================= -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <span class="text-xs font-bold uppercase tracking-wider text-indigo-600 dark:text-indigo-400">Real
                    Customers, Real Experiences</span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white mt-1">Loved by over 120,000+
                    Shoppers</h2>
                <div class="flex items-center justify-center gap-1 text-amber-400 mt-2 text-lg">
                    <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                    <span class="text-xs font-bold text-slate-700 dark:text-slate-300 ml-1">4.9 / 5.0 Average
                        Rating</span>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div
                    class="bg-white dark:bg-slate-900 p-6 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center space-x-1 text-amber-400 text-sm mb-3">
                            <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                        </div>
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed italic">
                            "The Aura Sound Pro headphones completely blew away my expectations. Noise cancellation is
                            on par with the best studio gear, and delivery took less than 48 hours to my doorstep."
                        </p>
                    </div>
                    <div class="flex items-center space-x-3 mt-6 pt-4 border-t border-slate-100 dark:border-slate-800">
                        <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100&auto=format&fit=crop&q=80"
                            alt="Sarah J." class="w-10 h-10 rounded-full object-cover">
                        <div>
                            <h5 class="text-xs font-bold text-slate-900 dark:text-white flex items-center gap-1">
                                <span>Sarah Jenkins</span>
                                <span class="text-emerald-500" title="Verified Buyer">✓</span>
                            </h5>
                            <span class="text-[11px] text-slate-400">Verified Buyer • 2 days ago</span>
                        </div>
                    </div>
                </div>

                <div
                    class="bg-white dark:bg-slate-900 p-6 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center space-x-1 text-amber-400 text-sm mb-3">
                            <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                        </div>
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed italic">
                            "The Titanium Smartwatch is flawless. Battery truly lasts 2 weeks on a single charge and the
                            UI is so responsive. I also love the checkout experience here, super smooth."
                        </p>
                    </div>
                    <div class="flex items-center space-x-3 mt-6 pt-4 border-t border-slate-100 dark:border-slate-800">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&auto=format&fit=crop&q=80"
                            alt="Marcus T." class="w-10 h-10 rounded-full object-cover">
                        <div>
                            <h5 class="text-xs font-bold text-slate-900 dark:text-white flex items-center gap-1">
                                <span>Marcus Thorne</span>
                                <span class="text-emerald-500" title="Verified Buyer">✓</span>
                            </h5>
                            <span class="text-[11px] text-slate-400">Verified Buyer • 1 week ago</span>
                        </div>
                    </div>
                </div>

                <div
                    class="bg-white dark:bg-slate-900 p-6 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center space-x-1 text-amber-400 text-sm mb-3">
                            <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                        </div>
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed italic">
                            "Customer support helped me exchange sizing within an hour on live chat. The sneakers are
                            ridiculously light and comfortable. Will 100% order again!"
                        </p>
                    </div>
                    <div class="flex items-center space-x-3 mt-6 pt-4 border-t border-slate-100 dark:border-slate-800">
                        <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&auto=format&fit=crop&q=80"
                            alt="Elena R." class="w-10 h-10 rounded-full object-cover">
                        <div>
                            <h5 class="text-xs font-bold text-slate-900 dark:text-white flex items-center gap-1">
                                <span>Elena Rodriguez</span>
                                <span class="text-emerald-500" title="Verified Buyer">✓</span>
                            </h5>
                            <span class="text-[11px] text-slate-400">Verified Buyer • 3 weeks ago</span>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- ================= BECOME AS VENDOR SECTION ================= -->
        <section id="vendor-registration" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div
                class="relative rounded-3xl overflow-hidden bg-gradient-to-br from-slate-900 via-slate-950 to-indigo-950 text-white p-8 sm:p-12 border border-amber-500/20 shadow-2xl">
                <!-- Background Glowing Blur Circles -->
                <div
                    class="absolute -top-24 -right-24 w-96 h-96 bg-amber-500/10 rounded-full blur-3xl pointer-events-none">
                </div>
                <div
                    class="absolute -bottom-24 -left-24 w-96 h-96 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none">
                </div>

                <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-8">
                        <div
                            class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-amber-500/20 text-amber-300 border border-amber-500/30 text-xs font-black uppercase tracking-wider mb-4">
                            <span>🚀</span>
                            <span>Partner With Us</span>
                        </div>
                        <h2
                            class="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight text-white leading-tight">
                            Expand Your Business. <br class="hidden sm:inline">
                            <span
                                class="bg-gradient-to-r from-amber-400 via-orange-400 to-amber-200 bg-clip-text text-transparent">
                                Become as Vendor
                            </span> Today!
                        </h2>
                        <p class="text-slate-300 text-xs sm:text-sm mt-3 leading-relaxed max-w-2xl">
                            List your products on ShopVerse and connect with over 120,000+ active customers worldwide.
                            Enjoy automated logistics, seamless payment processing, and powerful inventory management
                            tools.
                        </p>

                        <!-- Key Benefits Pills -->
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 mt-6">
                            <div
                                class="flex items-center space-x-2 text-xs font-semibold text-slate-200 bg-white/5 backdrop-blur-md rounded-xl p-2.5 border border-white/10">
                                <span class="text-amber-400 font-bold text-sm">✓</span>
                                <span>0% Platform Fees (90 Days)</span>
                            </div>
                            <div
                                class="flex items-center space-x-2 text-xs font-semibold text-slate-200 bg-white/5 backdrop-blur-md rounded-xl p-2.5 border border-white/10">
                                <span class="text-amber-400 font-bold text-sm">✓</span>
                                <span>Fast Weekly Direct Payouts</span>
                            </div>
                            <div
                                class="flex items-center space-x-2 text-xs font-semibold text-slate-200 bg-white/5 backdrop-blur-md rounded-xl p-2.5 border border-white/10">
                                <span class="text-amber-400 font-bold text-sm">✓</span>
                                <span>Dedicated Merchant Support</span>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-4 flex flex-col items-start lg:items-center justify-center">
                        <div
                            class="w-full max-w-sm bg-white/5 backdrop-blur-xl border border-white/10 rounded-2xl p-6 text-center shadow-xl">
                            <div
                                class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-amber-500 to-orange-500 text-white mx-auto flex items-center justify-center shadow-lg shadow-amber-500/30 mb-3">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                            <h4 class="text-lg font-black text-white">Start Selling</h4>
                            <p class="text-[11px] text-slate-300 mt-1 mb-5">Takes only 2 minutes to create your vendor
                                store account.</p>

                            <button type="button" @click="vendorModal = true"
                                class="inline-flex items-center justify-center w-full py-3.5 px-6 rounded-xl bg-gradient-to-r from-amber-400 via-orange-500 to-amber-500 hover:from-amber-500 hover:to-orange-600 text-slate-950 font-black text-xs uppercase tracking-wider shadow-lg shadow-orange-500/30 hover:shadow-orange-500/50 transition-all duration-200 transform hover:scale-[1.02] active:scale-[0.98] group cursor-pointer">
                                <span>Become as Vendor</span>
                                <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </button>
                            <span class="block text-[10px] text-slate-400 mt-2.5">No credit card required for
                                registration</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= VIP NEWSLETTER SIGNUP ================= -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div
                class="bg-gradient-to-r from-indigo-900 via-indigo-800 to-purple-900 rounded-3xl p-8 sm:p-12 text-white relative overflow-hidden shadow-xl">
                <div class="relative z-10 max-w-2xl mx-auto text-center">
                    <span
                        class="px-3 py-1 rounded-full bg-white/20 backdrop-blur-md text-white text-xs font-extrabold uppercase tracking-wider inline-block mb-3">
                        VIP Member Perks
                    </span>
                    <h2 class="text-2xl sm:text-4xl font-black">Unlock 15% Off Your Next Order</h2>
                    <p class="text-xs sm:text-sm text-slate-200 mt-2">
                        Subscribe to get exclusive secret drop notifications, private member flash sales, and trend
                        alerts directly to your inbox.
                    </p>

                    <!-- Subscription Form -->
                    <form @submit.prevent="submitNewsletter()"
                        class="mt-6 flex flex-col sm:flex-row gap-3 max-w-md mx-auto">
                        <input type="email" x-model="newsletterEmail" placeholder="Enter your email address..."
                            required
                            class="flex-1 px-4 py-3 rounded-xl bg-white/10 backdrop-blur-md text-white placeholder-slate-300 border border-white/20 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-white" />
                        <button type="submit"
                            class="px-6 py-3 rounded-xl bg-white text-indigo-950 hover:bg-slate-100 font-extrabold text-xs sm:text-sm transition-all shadow-md shrink-0">
                            Subscribe Now
                        </button>
                    </form>

                    <p class="text-[11px] text-slate-300/80 mt-3">We respect your privacy. No spam ever, unsubscribe
                        anytime.</p>
                </div>
            </div>
        </section>

        <!-- ================= STORE FOOTER ================= -->
        <footer
            class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-6 border-t border-slate-200 dark:border-slate-800 text-slate-500 dark:text-slate-400 text-xs">
            <div class="grid grid-cols-2 md:grid-cols-5 gap-8 mb-12">

                <!-- Col 1: Store Brand Info -->
                <div class="col-span-2">
                    <div class="flex items-center space-x-2.5 mb-3">
                        <div
                            class="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center text-white font-bold">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                        </div>
                        <span class="text-lg font-black text-slate-900 dark:text-white">ShopVerse</span>
                    </div>
                    <p class="text-xs leading-relaxed max-w-sm mb-4">
                        Curated premium marketplace for modern tech, minimalist fashion, and elevated lifestyle
                        essentials. Built with elegance and performance.
                    </p>
                    <div class="flex space-x-3 text-slate-400">
                        <a href="#"
                            class="w-8 h-8 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center hover:text-indigo-600 transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z" />
                            </svg>
                        </a>
                        <a href="#"
                            class="w-8 h-8 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center hover:text-indigo-600 transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                            </svg>
                        </a>
                        <a href="#"
                            class="w-8 h-8 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center hover:text-indigo-600 transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z" />
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Col 2: Shop Links -->
                <div>
                    <h5 class="text-xs font-black uppercase tracking-wider text-slate-900 dark:text-white mb-3">Shop
                        Collections</h5>
                    <ul class="space-y-2">
                        <li><a href="#" @click.prevent="selectedCategory = 'audio'; scrollToCatalog()"
                                class="hover:text-indigo-600 transition">Audio & Sound</a></li>
                        <li><a href="#" @click.prevent="selectedCategory = 'wearables'; scrollToCatalog()"
                                class="hover:text-indigo-600 transition">Smart Wearables</a></li>
                        <li><a href="#" @click.prevent="selectedCategory = 'footwear'; scrollToCatalog()"
                                class="hover:text-indigo-600 transition">Sneakers & Kicks</a></li>
                        <li><a href="#" @click.prevent="selectedCategory = 'apparel'; scrollToCatalog()"
                                class="hover:text-indigo-600 transition">Men's & Women's Fashion</a></li>
                        <li><a href="#" @click.prevent="selectedCategory = 'workspace'; scrollToCatalog()"
                                class="hover:text-indigo-600 transition">Workspace & Tech</a></li>
                    </ul>
                </div>

                <!-- Col 3: Customer Care -->
                <div>
                    <h5 class="text-xs font-black uppercase tracking-wider text-slate-900 dark:text-white mb-3">
                        Customer Care</h5>
                    <ul class="space-y-2">
                        <li><a href="#" class="hover:text-indigo-600 transition">Help Center & FAQ</a></li>
                        <li><a href="#" class="hover:text-indigo-600 transition">Track Your Shipment</a></li>
                        <li><a href="#" class="hover:text-indigo-600 transition">Returns & Exchanges</a></li>
                        <li><a href="#" class="hover:text-indigo-600 transition">Shipping Rates & Policies</a>
                        </li>
                        <li><a href="#" class="hover:text-indigo-600 transition">Contact Support</a></li>
                    </ul>
                </div>

                <!-- Col 4: About & Legal -->
                <div>
                    <h5 class="text-xs font-black uppercase tracking-wider text-slate-900 dark:text-white mb-3">Company
                    </h5>
                    <ul class="space-y-2">
                        <li><a href="#" class="hover:text-indigo-600 transition">About ShopVerse</a></li>
                        <li><a href="#" class="hover:text-indigo-600 transition">Sustainability Pledge</a></li>
                        <li><a href="#" class="hover:text-indigo-600 transition">Affiliate Program</a></li>
                        <li><a href="#" class="hover:text-indigo-600 transition">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-indigo-600 transition">Terms of Service</a></li>
                    </ul>
                </div>

            </div>

            <!-- Bottom Copyright & Accepted Payment Methods -->
            <div
                class="pt-6 border-t border-slate-200 dark:border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-4">
                <p>&copy; 2026 ShopVerse Inc. All rights reserved. Designed for optimal frontend performance.</p>

                <!-- Payment Badges -->
                <div class="flex items-center space-x-2 text-slate-400">
                    <span
                        class="px-2 py-1 bg-slate-100 dark:bg-slate-800 rounded font-bold text-[10px] text-slate-600 dark:text-slate-300">VISA</span>
                    <span
                        class="px-2 py-1 bg-slate-100 dark:bg-slate-800 rounded font-bold text-[10px] text-slate-600 dark:text-slate-300">MasterCard</span>
                    <span
                        class="px-2 py-1 bg-slate-100 dark:bg-slate-800 rounded font-bold text-[10px] text-slate-600 dark:text-slate-300">AMEX</span>
                    <span
                        class="px-2 py-1 bg-slate-100 dark:bg-slate-800 rounded font-bold text-[10px] text-slate-600 dark:text-slate-300">Apple
                        Pay</span>
                    <span
                        class="px-2 py-1 bg-slate-100 dark:bg-slate-800 rounded font-bold text-[10px] text-slate-600 dark:text-slate-300">PayPal</span>
                </div>
            </div>
        </footer>

        <!-- ================= SLIDE-OVER SHOPPING CART DRAWER ================= -->
        <div x-show="cartOpen" x-cloak class="fixed inset-0 z-50 overflow-hidden" aria-labelledby="slide-over-title"
            role="dialog" aria-modal="true">
            <!-- Backdrop Overlay -->
            <div x-show="cartOpen" x-transition:enter="ease-in-out duration-300" x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100" x-transition:leave="ease-in-out duration-300"
                x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click="cartOpen = false"
                class="fixed inset-0 bg-slate-950/60 backdrop-blur-xs transition-opacity"></div>

            <div class="fixed inset-y-0 right-0 max-w-full flex pl-10">
                <div x-show="cartOpen" x-transition:enter="transform transition ease-in-out duration-300"
                    x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
                    x-transition:leave="transform transition ease-in-out duration-300"
                    x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
                    class="w-screen max-w-md bg-white dark:bg-slate-900 shadow-2xl flex flex-col justify-between">
                    <!-- Cart Header -->
                    <div class="p-6 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                            <h3 class="text-base font-black text-slate-900 dark:text-white">Your Shopping Cart</h3>
                            <span
                                class="px-2 py-0.5 rounded-full text-xs font-bold bg-indigo-100 dark:bg-indigo-900/60 text-indigo-600 dark:text-indigo-400"
                                x-text="cartTotalCount() + ' items'"></span>
                        </div>
                        <button @click="cartOpen = false"
                            class="p-1 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <!-- Free Shipping Progress Tracker -->
                    <div
                        class="px-6 py-3 bg-slate-50 dark:bg-slate-800/60 border-b border-slate-200 dark:border-slate-800">
                        <div class="flex justify-between text-xs font-semibold mb-1">
                            <span
                                x-text="cartSubtotal() >= 75 ? '🎉 You unlocked FREE Shipping!' : 'Add $' + (75 - cartSubtotal()).toFixed(2) + ' more for FREE shipping'"></span>
                            <span x-text="Math.min(100, Math.round((cartSubtotal() / 75) * 100)) + '%'"></span>
                        </div>
                        <div class="w-full h-2 rounded-full bg-slate-200 dark:bg-slate-700 overflow-hidden">
                            <div class="h-full bg-indigo-600 rounded-full transition-all duration-300"
                                :style="'width: ' + Math.min(100, (cartSubtotal() / 75) * 100) + '%'"></div>
                        </div>
                    </div>

                    <!-- Cart Items Scrollable List -->
                    <div class="flex-1 overflow-y-auto p-6 space-y-4">

                        <!-- Empty Cart State -->
                        <div x-show="cart.length === 0" class="text-center py-16">
                            <div
                                class="w-16 h-16 rounded-full bg-indigo-50 dark:bg-indigo-950 flex items-center justify-center text-indigo-600 mx-auto mb-3">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                </svg>
                            </div>
                            <h4 class="text-base font-bold text-slate-900 dark:text-white">Your cart is empty</h4>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 max-w-xs mx-auto">Explore our
                                curated collections and add your favorite items!</p>
                            <button @click="cartOpen = false; scrollToCatalog()"
                                class="mt-4 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs transition">
                                Start Shopping
                            </button>
                        </div>

                        <!-- Items List -->
                        <template x-for="(item, idx) in cart" :key="idx">
                            <div
                                class="flex items-center gap-3 p-3 rounded-2xl bg-slate-50 dark:bg-slate-800/80 border border-slate-200/80 dark:border-slate-800">
                                <img :src="item.image" :alt="item.name"
                                    class="w-16 h-16 rounded-xl object-cover shrink-0 border border-slate-200 dark:border-slate-700">

                                <div class="flex-1 min-w-0">
                                    <h5 class="text-xs font-bold text-slate-900 dark:text-white truncate"
                                        x-text="item.name"></h5>
                                    <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">
                                        <span x-show="item.selectedColor"
                                            x-text="'Color: ' + item.selectedColor"></span>
                                        <span x-show="item.selectedSize"
                                            x-text="' | Size: ' + item.selectedSize"></span>
                                    </p>
                                    <div class="text-xs font-black text-indigo-600 dark:text-indigo-400 mt-1"
                                        x-text="'$' + (item.price * item.quantity).toFixed(2)"></div>
                                </div>

                                <!-- Quantity Controls (+ / -) -->
                                <div
                                    class="flex items-center space-x-1.5 bg-white dark:bg-slate-900 rounded-lg border border-slate-200 dark:border-slate-700 p-1">
                                    <button @click="updateCartQty(idx, -1)"
                                        class="w-5 h-5 rounded flex items-center justify-center text-xs font-bold hover:bg-slate-100 dark:hover:bg-slate-800">-</button>
                                    <span class="w-5 text-center text-xs font-bold" x-text="item.quantity"></span>
                                    <button @click="updateCartQty(idx, 1)"
                                        class="w-5 h-5 rounded flex items-center justify-center text-xs font-bold hover:bg-slate-100 dark:hover:bg-slate-800">+</button>
                                </div>

                                <!-- Remove Button -->
                                <button @click="removeFromCart(idx)" class="text-slate-400 hover:text-rose-500 p-1"
                                    title="Remove item">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        </template>

                    </div>

                    <!-- Cart Footer / Summary & Checkout -->
                    <div x-show="cart.length > 0"
                        class="p-6 border-t border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900/90">

                        <!-- Promo Code Input -->
                        <div class="flex gap-2 mb-4">
                            <input type="text" x-model="couponCode" placeholder="Promo code (try 'LUXE20')"
                                class="flex-1 px-3 py-2 text-xs rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 focus:outline-none focus:ring-1 focus:ring-indigo-500 uppercase font-semibold" />
                            <button @click="applyCoupon()"
                                class="px-4 py-2 bg-slate-900 hover:bg-slate-800 dark:bg-slate-700 dark:hover:bg-slate-600 text-white rounded-xl text-xs font-bold transition">
                                Apply
                            </button>
                        </div>

                        <!-- Price Breakdown -->
                        <div class="space-y-1.5 text-xs text-slate-500 dark:text-slate-400 mb-4">
                            <div class="flex justify-between">
                                <span>Subtotal</span>
                                <span class="font-bold text-slate-800 dark:text-slate-200"
                                    x-text="'$' + cartSubtotal().toFixed(2)"></span>
                            </div>
                            <template x-if="discountAmount() > 0">
                                <div class="flex justify-between text-emerald-600 font-bold">
                                    <span>Discount (20% OFF)</span>
                                    <span x-text="'-$' + discountAmount().toFixed(2)"></span>
                                </div>
                            </template>
                            <div class="flex justify-between">
                                <span>Estimated Shipping</span>
                                <span class="font-bold text-slate-800 dark:text-slate-200"
                                    x-text="cartSubtotal() >= 75 ? 'FREE' : '$9.99'"></span>
                            </div>
                            <div
                                class="pt-2 border-t border-slate-200 dark:border-slate-800 flex justify-between text-sm font-black text-slate-900 dark:text-white">
                                <span>Total Order</span>
                                <span class="text-indigo-600 dark:text-indigo-400"
                                    x-text="'$' + cartFinalTotal().toFixed(2)"></span>
                            </div>
                        </div>

                        <!-- Checkout Button -->
                        <button @click="proceedCheckout()"
                            class="w-full py-3.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-black text-xs uppercase tracking-wider transition shadow-lg shadow-indigo-600/30 flex items-center justify-center gap-2">
                            <span>Proceed to Checkout</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </button>

                        <div class="mt-3 flex items-center justify-center space-x-4 text-[10px] text-slate-400">
                            <span>🔒 256-Bit Encrypted</span>
                            <span>⚡ Instant Dispatch</span>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- ================= QUICK VIEW PRODUCT MODAL ================= -->
        <div x-show="quickViewModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title"
            role="dialog" aria-modal="true">
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
                <!-- Modal Backdrop -->
                <div x-show="quickViewModal" x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                    x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0" @click="quickViewModal = false"
                    class="fixed inset-0 bg-slate-950/60 backdrop-blur-xs transition-opacity"></div>

                <!-- Modal Dialog Content -->
                <div x-show="quickViewModal" x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    class="relative bg-white dark:bg-slate-900 rounded-3xl max-w-3xl w-full p-6 sm:p-8 text-left shadow-2xl border border-slate-200 dark:border-slate-800 my-8 overflow-hidden z-10">
                    <!-- Close button -->
                    <button @click="quickViewModal = false"
                        class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1.5 rounded-full bg-slate-100 dark:bg-slate-800">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>

                    <template x-if="activeProduct">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8 items-center">

                            <!-- Left: Gallery Image Preview -->
                            <div class="space-y-3">
                                <div
                                    class="rounded-2xl overflow-hidden aspect-square bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700">
                                    <img :src="modalSelectedImage || activeProduct.image" :alt="activeProduct.name"
                                        class="w-full h-full object-cover">
                                </div>

                                <!-- Small Thumbnails -->
                                <div class="flex space-x-2">
                                    <button @click="modalSelectedImage = activeProduct.image"
                                        class="w-14 h-14 rounded-xl overflow-hidden border-2 transition"
                                        :class="modalSelectedImage === activeProduct.image ? 'border-indigo-600' :
                                            'border-transparent opacity-60 hover:opacity-100'">
                                        <img :src="activeProduct.image" class="w-full h-full object-cover">
                                    </button>
                                    <template x-for="(img, i) in activeProduct.gallery" :key="i">
                                        <button @click="modalSelectedImage = img"
                                            class="w-14 h-14 rounded-xl overflow-hidden border-2 transition"
                                            :class="modalSelectedImage === img ? 'border-indigo-600' :
                                                'border-transparent opacity-60 hover:opacity-100'">
                                            <img :src="img" class="w-full h-full object-cover">
                                        </button>
                                    </template>
                                </div>
                            </div>

                            <!-- Right: Product Specifications -->
                            <div>
                                <span
                                    class="text-xs font-bold uppercase tracking-wider text-indigo-600 dark:text-indigo-400"
                                    x-text="activeProduct.categoryName"></span>
                                <h3 class="text-xl sm:text-2xl font-black text-slate-900 dark:text-white mt-1"
                                    x-text="activeProduct.name"></h3>

                                <div class="flex items-center space-x-2 mt-2">
                                    <div class="flex text-amber-400 text-sm">
                                        <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                                    </div>
                                    <span class="text-xs font-bold text-slate-700 dark:text-slate-300"
                                        x-text="activeProduct.rating"></span>
                                    <span class="text-xs text-slate-400"
                                        x-text="'(' + activeProduct.reviewsCount + ' verified reviews)'"></span>
                                </div>

                                <!-- Price -->
                                <div class="flex items-baseline space-x-3 mt-3">
                                    <span class="text-2xl font-black text-slate-900 dark:text-white"
                                        x-text="'$' + activeProduct.price.toFixed(2)"></span>
                                    <template x-if="activeProduct.originalPrice > activeProduct.price">
                                        <span class="text-sm text-slate-400 line-through"
                                            x-text="'$' + activeProduct.originalPrice.toFixed(2)"></span>
                                    </template>
                                    <span
                                        class="px-2 py-0.5 rounded-md bg-emerald-100 dark:bg-emerald-950 text-emerald-600 dark:text-emerald-400 text-xs font-bold">
                                        In Stock
                                    </span>
                                </div>

                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-3 leading-relaxed"
                                    x-text="activeProduct.description"></p>

                                <!-- Color Options -->
                                <div class="mt-4">
                                    <span class="block text-xs font-bold text-slate-900 dark:text-white mb-1.5">Color:
                                        <strong class="text-indigo-600" x-text="modalColor"></strong></span>
                                    <div class="flex space-x-2">
                                        <template x-for="c in activeProduct.colors" :key="c">
                                            <button @click="modalColor = c"
                                                class="w-6 h-6 rounded-full border-2 transition-transform"
                                                :class="modalColor === c ?
                                                    'scale-110 border-indigo-600 ring-2 ring-indigo-300' :
                                                    'border-slate-300'"
                                                :style="'background-color: ' + c"></button>
                                        </template>
                                    </div>
                                </div>

                                <!-- Size Options -->
                                <template x-if="activeProduct.sizes">
                                    <div class="mt-4">
                                        <span
                                            class="block text-xs font-bold text-slate-900 dark:text-white mb-1.5">Select
                                            Size</span>
                                        <div class="flex flex-wrap gap-2">
                                            <template x-for="s in activeProduct.sizes" :key="s">
                                                <button @click="modalSize = s"
                                                    :class="modalSize === s ?
                                                        'bg-indigo-600 text-white font-bold border-indigo-600' :
                                                        'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border-slate-200 dark:border-slate-700'"
                                                    class="px-3 py-1.5 rounded-lg text-xs border transition"
                                                    x-text="s"></button>
                                            </template>
                                        </div>
                                    </div>
                                </template>

                                <!-- Quantity and Add to Cart -->
                                <div class="mt-6 flex items-center gap-3">
                                    <div
                                        class="flex items-center space-x-2 bg-slate-100 dark:bg-slate-800 rounded-xl p-1.5 border border-slate-200 dark:border-slate-700">
                                        <button @click="if(modalQty > 1) modalQty--"
                                            class="w-7 h-7 rounded-lg flex items-center justify-center font-bold text-sm hover:bg-white dark:hover:bg-slate-700">-</button>
                                        <span class="w-8 text-center font-black text-sm" x-text="modalQty"></span>
                                        <button @click="modalQty++"
                                            class="w-7 h-7 rounded-lg flex items-center justify-center font-bold text-sm hover:bg-white dark:hover:bg-slate-700">+</button>
                                    </div>

                                    <button @click="addToCartFromModal()"
                                        class="flex-1 py-3 px-6 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs uppercase tracking-wider transition shadow-lg shadow-indigo-600/30 flex items-center justify-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                        </svg>
                                        <span>Add To Cart</span>
                                    </button>
                                </div>

                                <div
                                    class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center space-x-4 text-[11px] text-slate-400">
                                    <span>🚚 Free delivery 2-4 days</span>
                                    <span>🛡️ 2-Year warranty</span>
                                </div>

                            </div>

                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- ================= WISHLIST QUICK MODAL ================= -->
        <div x-show="showWishlistModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex items-center justify-center min-h-screen px-4 text-center">
                <div @click="showWishlistModal = false" class="fixed inset-0 bg-slate-950/60 backdrop-blur-xs"></div>

                <div
                    class="relative bg-white dark:bg-slate-900 rounded-3xl max-w-lg w-full p-6 text-left shadow-2xl border border-slate-200 dark:border-slate-800 z-10">
                    <div
                        class="flex items-center justify-between pb-4 border-b border-slate-200 dark:border-slate-800">
                        <div class="flex items-center space-x-2">
                            <span class="text-rose-500 text-lg">❤️</span>
                            <h3 class="text-base font-black text-slate-900 dark:text-white">Your Saved Wishlist</h3>
                        </div>
                        <button @click="showWishlistModal = false" class="text-slate-400 hover:text-slate-600 p-1">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div class="py-4 space-y-3 max-h-96 overflow-y-auto">
                        <template x-if="wishlist.length === 0">
                            <div class="text-center py-8">
                                <p class="text-xs text-slate-400">Your wishlist is currently empty. Click the heart
                                    icon on any product to save it here!</p>
                            </div>
                        </template>

                        <template x-for="pId in wishlist" :key="pId">
                            <div
                                class="flex items-center justify-between p-3 rounded-2xl bg-slate-50 dark:bg-slate-800">
                                <div class="flex items-center space-x-3">
                                    <img :src="getProductById(pId)?.image" class="w-12 h-12 rounded-xl object-cover">
                                    <div>
                                        <h5 class="text-xs font-bold text-slate-900 dark:text-white"
                                            x-text="getProductById(pId)?.name"></h5>
                                        <span class="text-xs font-black text-indigo-600 dark:text-indigo-400"
                                            x-text="'$' + getProductById(pId)?.price.toFixed(2)"></span>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <button @click="addToCart(getProductById(pId)); toggleWishlist(pId)"
                                        class="px-3 py-1.5 rounded-lg bg-indigo-600 text-white text-xs font-bold hover:bg-indigo-700">
                                        Move to Cart
                                    </button>
                                    <button @click="toggleWishlist(pId)"
                                        class="text-rose-500 hover:text-rose-700 p-1 text-xs">✕</button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= BECOME AS VENDOR MODAL ================= -->
        <div x-show="vendorModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto"
            aria-labelledby="vendor-modal-title" role="dialog" aria-modal="true">
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
                <!-- Modal Backdrop -->
                <div x-show="vendorModal" x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                    x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0" @click="vendorModal = false"
                    class="fixed inset-0 bg-slate-950/70 backdrop-blur-xs transition-opacity"></div>

                <!-- Modal Dialog Content -->
                <div x-show="vendorModal" x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    class="relative bg-white dark:bg-slate-900 rounded-3xl max-w-xl w-full p-6 sm:p-8 text-left shadow-2xl border border-slate-200 dark:border-slate-800 my-8 overflow-hidden z-10">
                    <!-- Close Button -->
                    <button @click="vendorModal = false"
                        class="absolute top-5 right-5 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1.5 rounded-full bg-slate-100 dark:bg-slate-800 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>

                    <!-- Modal Header -->
                    <div class="flex items-center space-x-3 mb-5">
                        <div
                            class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-amber-500 to-orange-500 flex items-center justify-center text-white shadow-lg shadow-amber-500/30">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-black text-slate-900 dark:text-white" id="vendor-modal-title">
                                Become as Vendor
                            </h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                Register your store profile and start selling on ShopVerse.
                            </p>
                        </div>
                    </div>

                    <!-- Logged-in User Badge info -->
                    <div
                        class="mb-5 p-3 rounded-2xl bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-900/50 flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <span class="text-base">👤</span>
                            <div class="text-xs">
                                <span class="text-slate-500 dark:text-slate-400">Merchant User:</span>
                                <strong
                                    class="text-slate-900 dark:text-amber-200 ml-1">{{ Auth::user()->name }}</strong>
                                <span
                                    class="text-slate-400 text-[11px] block sm:inline">({{ Auth::user()->email }})</span>
                            </div>
                        </div>
                        <span
                            class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-200 text-amber-900 dark:bg-amber-800 dark:text-amber-100">
                            Verified Account
                        </span>
                    </div>

                    <!-- Vendor Form matching migrations: business_name, business_type, address, phone, description -->
                    <form action="{{ route('vendor.store') }}" method="POST" class="space-y-4">
                        @csrf

                        <!-- 1. Business Name -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                                Business Name <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="business_name" x-model="vendorForm.business_name" required
                                placeholder="e.g. Apex Electronics & Audio Store"
                                class="w-full px-3.5 py-2.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 text-xs focus:ring-2 focus:ring-amber-500 focus:outline-none transition" />
                        </div>

                        <!-- 2. Business Type & Phone (2 Columns) -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                                    Business Type <span class="text-rose-500">*</span>
                                </label>
                                <select name="business_type" x-model="vendorForm.business_type" required
                                    class="w-full px-3.5 py-2.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 text-xs focus:ring-2 focus:ring-amber-500 focus:outline-none transition cursor-pointer">
                                    <option value="Retailer">Retail Store / Individual</option>
                                    <option value="Wholesaler">Wholesaler / Distributor</option>
                                    <option value="Manufacturer">Manufacturer / Brand</option>
                                    <option value="Artisan">Artisan / Handcrafted</option>
                                    <option value="Importer">Direct Importer / Exporter</option>
                                    <option value="Other">Other Category</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                                    Phone Number <span class="text-rose-500">*</span>
                                </label>
                                <input type="tel" name="phone" x-model="vendorForm.phone" required
                                    placeholder="e.g. +91 98765 43210"
                                    class="w-full px-3.5 py-2.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 text-xs focus:ring-2 focus:ring-amber-500 focus:outline-none transition" />
                            </div>
                        </div>

                        <!-- 3. Business Address -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                                Business / Store Address <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="address" x-model="vendorForm.address" required
                                placeholder="Store location, street address, city, state, postal code"
                                class="w-full px-3.5 py-2.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 text-xs focus:ring-2 focus:ring-amber-500 focus:outline-none transition" />
                        </div>

                        <!-- 4. Description -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                                Store Description <span class="text-rose-500">*</span>
                            </label>
                            <textarea name="description" x-model="vendorForm.description" rows="3" required
                                placeholder="Tell us about your brand, what products you will sell, and your experience..."
                                class="w-full px-3.5 py-2.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-900 dark:text-slate-100 border border-slate-200 dark:border-slate-700 text-xs focus:ring-2 focus:ring-amber-500 focus:outline-none transition resize-none"></textarea>
                        </div>

                        <!-- Terms Agreement -->
                        <div class="flex items-center space-x-2 pt-1">
                            <input type="checkbox" id="vendor_agree" required checked
                                class="rounded border-slate-300 text-amber-600 focus:ring-amber-500 w-4 h-4 cursor-pointer" />
                            <label for="vendor_agree"
                                class="text-[11px] text-slate-500 dark:text-slate-400 cursor-pointer">
                                I agree to the <a href="#"
                                    class="text-amber-600 font-bold hover:underline">Seller Agreement</a> and <a
                                    href="#" class="text-amber-600 font-bold hover:underline">Marketplace
                                    Policy</a>.
                            </label>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center space-x-3 pt-2">
                            <button type="button" @click="vendorModal = false"
                                class="w-1/3 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-bold transition">
                                Cancel
                            </button>
                            <button type="submit"
                                class="w-2/3 py-2.5 rounded-xl bg-gradient-to-r from-amber-500 via-orange-500 to-amber-600 hover:from-amber-600 hover:to-orange-700 text-white font-extrabold text-xs uppercase tracking-wider shadow-lg shadow-orange-500/25 transition-all transform hover:scale-[1.01] active:scale-[0.99] flex items-center justify-center gap-1.5 cursor-pointer">
                                <span>Submit Application</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- ================= FLOATING TOAST FEEDBACK NOTIFICATION ================= -->
        <div x-show="toast.show" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 scale-95" x-cloak
            class="fixed bottom-6 right-6 z-50 flex items-center space-x-3 px-4 py-3 rounded-2xl bg-slate-900 text-white shadow-2xl border border-slate-700 max-w-sm">
            <div
                class="w-7 h-7 rounded-full bg-emerald-500 flex items-center justify-center text-white shrink-0 text-xs font-bold">
                ✓
            </div>
            <span class="text-xs font-semibold" x-text="toast.message"></span>
            <button @click="toast.show = false" class="text-slate-400 hover:text-white p-1 ml-auto">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

    </div>

    <!-- ================= JAVASCRIPT FRONTEND LOGIC (ALPINE.JS) ================= -->
    <x-slot name="scripts">
        <script>
            function ecommerceShop() {
                return {
                    showBanner: true,
                    searchQuery: '',
                    selectedCategory: 'all',
                    selectedTab: 'all',
                    sortBy: 'featured',
                    heroIndex: 0,
                    heroInterval: null,
                    cartOpen: false,
                    quickViewModal: false,
                    showWishlistModal: false,
                    vendorModal: false,
                    activeProduct: null,
                    modalSelectedImage: null,
                    modalColor: 'Black',
                    modalSize: 'M',
                    modalQty: 1,
                    couponCode: '',
                    appliedDiscount: 0,
                    newsletterEmail: '',
                    vendorForm: {
                        business_name: '',
                        business_type: 'Retailer',
                        phone: '',
                        address: '',
                        description: ''
                    },
                    wishlist: [1, 3], // Demo initial wishlisted item IDs
                    toast: {
                        show: false,
                        message: ''
                    },
                    timer: {
                        hours: 8,
                        minutes: 42,
                        seconds: 15
                    },

                    // Hero slides data
                    heroSlides: [{
                            tag: "Featured Audiophile Drop",
                            title: "Spatial Sound. Pure Silence.",
                            description: "Experience 48-hour ultra-rich wireless fidelity with active adaptive noise cancellation and aerospace titanium drivers.",
                            image: "https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=1200&auto=format&fit=crop&q=80",
                            category: "audio",
                            featuredProductId: 0
                        },
                        {
                            tag: "Spring Urban Collection",
                            title: "Elevated Streetwear Style.",
                            description: "Minimalist silhouettes crafted with organic heavyweight fabrics, engineered for urban versatility.",
                            image: "https://images.unsplash.com/photo-1556905055-8f358a7a47b2?w=1200&auto=format&fit=crop&q=80",
                            category: "apparel",
                            featuredProductId: 6
                        },
                        {
                            tag: "Next-Gen Performance",
                            title: "Stride Beyond Limits.",
                            description: "Ultra-responsive foam cushioning engineered to propel you through every marathon and city sprint.",
                            image: "https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=1200&auto=format&fit=crop&q=80",
                            category: "footwear",
                            featuredProductId: 2
                        }
                    ],

                    // Categories for horizontal pills
                    categoryList: [{
                            id: 'all',
                            name: 'All Products',
                            icon: '🌟'
                        },
                        {
                            id: 'audio',
                            name: 'Audio & Sound',
                            icon: '🎧'
                        },
                        {
                            id: 'wearables',
                            name: 'Smart Wearables',
                            icon: '⌚'
                        },
                        {
                            id: 'footwear',
                            name: 'Footwear',
                            icon: '👟'
                        },
                        {
                            id: 'apparel',
                            name: 'Fashion & Apparel',
                            icon: '👔'
                        },
                        {
                            id: 'accessories',
                            name: 'Accessories',
                            icon: '🎒'
                        },
                        {
                            id: 'workspace',
                            name: 'Workspace Tech',
                            icon: '💻'
                        }
                    ],

                    // Category showcase cards
                    featuredCategoryCards: [{
                            id: 1,
                            name: 'Audio Systems',
                            category: 'audio',
                            itemCount: 42,
                            image: 'https://images.unsplash.com/photo-1545454675-3531b543be5d?w=500&auto=format&fit=crop&q=80'
                        },
                        {
                            id: 2,
                            name: 'Smart Watches',
                            category: 'wearables',
                            itemCount: 38,
                            image: 'https://images.unsplash.com/photo-1524805444758-089113d48a6d?w=500&auto=format&fit=crop&q=80'
                        },
                        {
                            id: 3,
                            name: 'Performance Kicks',
                            category: 'footwear',
                            itemCount: 65,
                            image: 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500&auto=format&fit=crop&q=80'
                        },
                        {
                            id: 4,
                            name: 'Minimal Apparel',
                            category: 'apparel',
                            itemCount: 84,
                            image: 'https://images.unsplash.com/photo-1576995853123-5a10305d93c0?w=500&auto=format&fit=crop&q=80'
                        },
                        {
                            id: 5,
                            name: 'Bags & Eyewear',
                            category: 'accessories',
                            itemCount: 51,
                            image: 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=500&auto=format&fit=crop&q=80'
                        },
                        {
                            id: 6,
                            name: 'Workspace Gear',
                            category: 'workspace',
                            itemCount: 29,
                            image: 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=500&auto=format&fit=crop&q=80'
                        }
                    ],

                    // Flash deals items
                    flashDeals: [{
                            id: 101,
                            name: "Aura ANC Noise-Cancelling Earbuds Pro",
                            price: 79.00,
                            originalPrice: 149.00,
                            discount: "47% OFF",
                            soldCount: 38,
                            stockLeft: 12,
                            soldPercentage: 76,
                            image: "https://images.unsplash.com/photo-1590658268037-6bf12165a8df?w=600&auto=format&fit=crop&q=80"
                        },
                        {
                            id: 102,
                            name: "Minimalist Aerolite Mechanical Keyboard",
                            price: 95.00,
                            originalPrice: 160.00,
                            discount: "40% OFF",
                            soldCount: 44,
                            stockLeft: 6,
                            soldPercentage: 88,
                            image: "https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=600&auto=format&fit=crop&q=80"
                        },
                        {
                            id: 103,
                            name: "Apex Aviator Polarized Sunglasses",
                            price: 49.00,
                            originalPrice: 99.00,
                            discount: "50% OFF",
                            soldCount: 65,
                            stockLeft: 10,
                            soldPercentage: 85,
                            image: "https://images.unsplash.com/photo-1511499767150-a48a237f0083?w=600&auto=format&fit=crop&q=80"
                        }
                    ],

                    // Main catalog products
                    products: [{
                            id: 0,
                            name: "Aura Sound Pro Studio Headphones",
                            category: "audio",
                            categoryName: "Audio",
                            price: 249.00,
                            originalPrice: 329.00,
                            badge: "Best Seller",
                            badgeColor: "bg-indigo-600",
                            rating: 4.9,
                            reviewsCount: 184,
                            colors: ["#1e293b", "#f8fafc", "#ca8a04"],
                            description: "Aerospace titanium drivers, Hi-Res wireless certified with 48 hours continuous playback.",
                            image: "https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=700&auto=format&fit=crop&q=80",
                            gallery: [
                                "https://images.unsplash.com/photo-1546435770-a3e426bf472b?w=700&auto=format&fit=crop&q=80",
                                "https://images.unsplash.com/photo-1484704849700-f032a568e944?w=700&auto=format&fit=crop&q=80"
                            ],
                            isTrending: true,
                            isBestseller: true,
                            isNew: false
                        },
                        {
                            id: 1,
                            name: "Apex Chrono V2 Titanium Smartwatch",
                            category: "wearables",
                            categoryName: "Wearables",
                            price: 189.00,
                            originalPrice: 240.00,
                            badge: "Hot",
                            badgeColor: "bg-rose-600",
                            rating: 4.8,
                            reviewsCount: 142,
                            colors: ["#0f172a", "#94a3b8"],
                            description: "Sapphire crystal display, ECG monitoring, waterproof 50m with 14-day standby power.",
                            image: "https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=700&auto=format&fit=crop&q=80",
                            gallery: [
                                "https://images.unsplash.com/photo-1524805444758-089113d48a6d?w=700&auto=format&fit=crop&q=80"
                            ],
                            isTrending: true,
                            isBestseller: true,
                            isNew: false
                        },
                        {
                            id: 2,
                            name: "CloudStride Ultra Performance Kicks",
                            category: "footwear",
                            categoryName: "Footwear",
                            price: 135.00,
                            originalPrice: 170.00,
                            badge: "Popular",
                            badgeColor: "bg-amber-600",
                            rating: 4.9,
                            reviewsCount: 210,
                            colors: ["#dc2626", "#0284c7", "#1e293b"],
                            sizes: ["US 8", "US 9", "US 10", "US 11"],
                            description: "Propulsive nitrogen-infused midsole for ultra energy return during workouts & daily wear.",
                            image: "https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=700&auto=format&fit=crop&q=80",
                            gallery: [
                                "https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?w=700&auto=format&fit=crop&q=80"
                            ],
                            isTrending: true,
                            isBestseller: true,
                            isNew: false
                        },
                        {
                            id: 3,
                            name: "Lumix Custom Wireless Mechanical Keyboard",
                            category: "workspace",
                            categoryName: "Workspace",
                            price: 119.00,
                            originalPrice: 149.00,
                            badge: "New",
                            badgeColor: "bg-emerald-600",
                            rating: 4.7,
                            reviewsCount: 96,
                            colors: ["#ffffff", "#0f172a"],
                            description: "Gateron pre-lubed switches, hot-swappable PCB, south-facing RGB and sound dampening foam.",
                            image: "https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=700&auto=format&fit=crop&q=80",
                            gallery: [
                                "https://images.unsplash.com/photo-1618384887929-16ec33fab9ef?w=700&auto=format&fit=crop&q=80"
                            ],
                            isTrending: false,
                            isBestseller: false,
                            isNew: true
                        },
                        {
                            id: 4,
                            name: "Voyager Full-Grain Leather Commuter Backpack",
                            category: "accessories",
                            categoryName: "Accessories",
                            price: 89.00,
                            originalPrice: 120.00,
                            badge: "Limited",
                            badgeColor: "bg-purple-600",
                            rating: 4.8,
                            reviewsCount: 115,
                            colors: ["#78350f", "#1c1917"],
                            description: "Weatherproof wax coating, dedicated 16-inch padded laptop compartment & hidden passport pocket.",
                            image: "https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=700&auto=format&fit=crop&q=80",
                            gallery: [
                                "https://images.unsplash.com/photo-1622560480605-d83c853bc5c3?w=700&auto=format&fit=crop&q=80"
                            ],
                            isTrending: true,
                            isBestseller: false,
                            isNew: true
                        },
                        {
                            id: 5,
                            name: "Polaris Matte Aviator Polarized Eyewear",
                            category: "accessories",
                            categoryName: "Accessories",
                            price: 65.00,
                            originalPrice: 95.00,
                            badge: "-30%",
                            badgeColor: "bg-rose-600",
                            rating: 4.6,
                            reviewsCount: 78,
                            colors: ["#000000", "#78716c"],
                            description: "UV400 high-definition polarization with featherweight scratch-resistant alloy frames.",
                            image: "https://images.unsplash.com/photo-1511499767150-a48a237f0083?w=700&auto=format&fit=crop&q=80",
                            gallery: [
                                "https://images.unsplash.com/photo-1572635196237-14b3f281503f?w=700&auto=format&fit=crop&q=80"
                            ],
                            isTrending: false,
                            isBestseller: false,
                            isNew: true
                        },
                        {
                            id: 6,
                            name: "Nordic Minimalist Heavyweight Oversized Hoodie",
                            category: "apparel",
                            categoryName: "Apparel",
                            price: 79.00,
                            originalPrice: 110.00,
                            badge: "Must Have",
                            badgeColor: "bg-indigo-600",
                            rating: 4.9,
                            reviewsCount: 320,
                            colors: ["#f1f5f9", "#0f172a", "#84cc16"],
                            sizes: ["S", "M", "L", "XL"],
                            description: "480 GSM French terry cotton, dropped shoulders and double-layered hood for structural drape.",
                            image: "https://images.unsplash.com/photo-1556905055-8f358a7a47b2?w=700&auto=format&fit=crop&q=80",
                            gallery: [
                                "https://images.unsplash.com/photo-1576995853123-5a10305d93c0?w=700&auto=format&fit=crop&q=80"
                            ],
                            isTrending: true,
                            isBestseller: true,
                            isNew: false
                        },
                        {
                            id: 7,
                            name: "Aura MagCharge Minimalist Desk Lamp",
                            category: "workspace",
                            categoryName: "Workspace",
                            price: 54.00,
                            originalPrice: 75.00,
                            badge: "Staff Pick",
                            badgeColor: "bg-teal-600",
                            rating: 4.8,
                            reviewsCount: 88,
                            colors: ["#ffffff", "#0f172a"],
                            description: "Integrated 15W Qi fast wireless charging base with eye-care diffuse LED color temperature control.",
                            image: "https://images.unsplash.com/photo-1507473885765-e6ed057f782c?w=700&auto=format&fit=crop&q=80",
                            gallery: [
                                "https://images.unsplash.com/photo-1545454675-3531b543be5d?w=700&auto=format&fit=crop&q=80"
                            ],
                            isTrending: false,
                            isBestseller: true,
                            isNew: false
                        }
                    ],

                    // Shopping Cart list
                    cart: [{
                        id: 0,
                        name: "Aura Sound Pro Studio Headphones",
                        price: 249.00,
                        quantity: 1,
                        selectedColor: "Black",
                        selectedSize: "Standard",
                        image: "https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=700&auto=format&fit=crop&q=80"
                    }],

                    // Methods
                    initShop() {
                        // Auto-slide carousel every 6 seconds
                        this.heroInterval = setInterval(() => {
                            this.nextSlide();
                        }, 6000);

                        // Countdown ticker
                        setInterval(() => {
                            if (this.timer.seconds > 0) {
                                this.timer.seconds--;
                            } else {
                                this.timer.seconds = 59;
                                if (this.timer.minutes > 0) {
                                    this.timer.minutes--;
                                } else {
                                    this.timer.minutes = 59;
                                    if (this.timer.hours > 0) {
                                        this.timer.hours--;
                                    }
                                }
                            }
                        }, 1000);
                    },

                    formatTime(val) {
                        return val < 10 ? '0' + val : val;
                    },

                    nextSlide() {
                        this.heroIndex = (this.heroIndex + 1) % this.heroSlides.length;
                    },

                    prevSlide() {
                        this.heroIndex = (this.heroIndex - 1 + this.heroSlides.length) % this.heroSlides.length;
                    },

                    scrollToCatalog() {
                        const el = document.getElementById('catalog-section');
                        if (el) {
                            el.scrollIntoView({
                                behavior: 'smooth'
                            });
                        }
                    },

                    // Product filter logic
                    filteredProducts() {
                        let list = this.products;

                        // Category filter
                        if (this.selectedCategory !== 'all') {
                            list = list.filter(p => p.category === this.selectedCategory);
                        }

                        // Search Query filter
                        if (this.searchQuery.trim() !== '') {
                            const q = this.searchQuery.toLowerCase().trim();
                            list = list.filter(p =>
                                p.name.toLowerCase().includes(q) ||
                                p.description.toLowerCase().includes(q) ||
                                p.categoryName.toLowerCase().includes(q)
                            );
                        }

                        // Tab filter
                        if (this.selectedTab === 'trending') {
                            list = list.filter(p => p.isTrending);
                        } else if (this.selectedTab === 'bestseller') {
                            list = list.filter(p => p.isBestseller);
                        } else if (this.selectedTab === 'new') {
                            list = list.filter(p => p.isNew);
                        }

                        // Sorting
                        if (this.sortBy === 'price-low') {
                            list = [...list].sort((a, b) => a.price - b.price);
                        } else if (this.sortBy === 'price-high') {
                            list = [...list].sort((a, b) => b.price - a.price);
                        } else if (this.sortBy === 'rating') {
                            list = [...list].sort((a, b) => b.rating - a.rating);
                        }

                        return list;
                    },

                    getProductById(id) {
                        return this.products.find(p => p.id === id) || this.flashDeals.find(p => p.id === id);
                    },

                    isWishlisted(id) {
                        return this.wishlist.includes(id);
                    },

                    toggleWishlist(id) {
                        if (this.isWishlisted(id)) {
                            this.wishlist = this.wishlist.filter(item => item !== id);
                            this.showToast("Removed from wishlist");
                        } else {
                            this.wishlist.push(id);
                            this.showToast("Added to your wishlist ❤️");
                        }
                    },

                    // Cart Operations
                    addToCart(product, qty = 1, color = 'Standard', size = 'Standard') {
                        const existingIndex = this.cart.findIndex(i => i.id === product.id && i.selectedColor === color && i
                            .selectedSize === size);
                        if (existingIndex > -1) {
                            this.cart[existingIndex].quantity += qty;
                        } else {
                            this.cart.push({
                                id: product.id,
                                name: product.name,
                                price: product.price,
                                quantity: qty,
                                selectedColor: color,
                                selectedSize: size,
                                image: product.image
                            });
                        }
                        this.showToast(`Added "${product.name}" to cart! 🛍️`);
                    },

                    updateCartQty(index, delta) {
                        if (this.cart[index]) {
                            this.cart[index].quantity += delta;
                            if (this.cart[index].quantity <= 0) {
                                this.removeFromCart(index);
                            }
                        }
                    },

                    removeFromCart(index) {
                        this.cart.splice(index, 1);
                        this.showToast("Item removed from cart");
                    },

                    cartTotalCount() {
                        return this.cart.reduce((total, item) => total + item.quantity, 0);
                    },

                    cartSubtotal() {
                        return this.cart.reduce((total, item) => total + (item.price * item.quantity), 0);
                    },

                    discountAmount() {
                        return this.appliedDiscount > 0 ? (this.cartSubtotal() * this.appliedDiscount) : 0;
                    },

                    cartFinalTotal() {
                        const sub = this.cartSubtotal();
                        const discount = this.discountAmount();
                        const shipping = sub >= 75 || sub === 0 ? 0 : 9.99;
                        return Math.max(0, sub - discount + shipping);
                    },

                    applyCoupon() {
                        if (this.couponCode.trim().toUpperCase() === 'LUXE20') {
                            this.appliedDiscount = 0.20;
                            this.showToast("Coupon LUXE20 applied! 20% discount added 🎉");
                        } else if (this.couponCode.trim() !== '') {
                            this.showToast("Invalid promo code. Try code: LUXE20");
                        }
                    },

                    applyCouponCode(code) {
                        this.couponCode = code;
                        this.applyCoupon();
                        this.cartOpen = true;
                    },

                    proceedCheckout() {
                        this.showToast("Redirecting to checkout session... 💳");
                    },

                    // Quick View Modal
                    quickView(product) {
                        if (!product) return;
                        this.activeProduct = product;
                        this.modalSelectedImage = product.image;
                        this.modalColor = (product.colors && product.colors[0]) || 'Standard';
                        this.modalSize = (product.sizes && product.sizes[0]) || 'Standard';
                        this.modalQty = 1;
                        this.quickViewModal = true;
                    },

                    addToCartFromModal() {
                        if (this.activeProduct) {
                            this.addToCart(this.activeProduct, this.modalQty, this.modalColor, this.modalSize);
                            this.quickViewModal = false;
                            this.cartOpen = true;
                        }
                    },

                    submitNewsletter() {
                        if (this.newsletterEmail) {
                            this.showToast("Thank you for joining our VIP list! 💌 Check your inbox for 15% off.");
                            this.newsletterEmail = '';
                        }
                    },

                    submitVendorForm() {
                        if (!this.vendorForm.business_name || !this.vendorForm.phone || !this.vendorForm.address || !this
                            .vendorForm.description) {
                            this.showToast("Please fill all required vendor details!");
                            return;
                        }
                        this.showToast(`🎉 Vendor application for "${this.vendorForm.business_name}" submitted successfully!`);
                        this.vendorModal = false;
                        this.vendorForm = {
                            business_name: '',
                            business_type: 'Retailer',
                            phone: '',
                            address: '',
                            description: ''
                        };
                    },

                    showToast(msg) {
                        this.toast.message = msg;
                        this.toast.show = true;
                        setTimeout(() => {
                            this.toast.show = false;
                        }, 3500);
                    }
                };
            }
        </script>
    </x-slot>
</x-app-layout>
