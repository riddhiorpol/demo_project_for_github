<x-admin-layout>
    {{-- 
        ===================================================================
        SHOPVERSE - ENTERPRISE ADMIN CONTROL CENTER
        ===================================================================
        * Modular Frontend UI powered by Tailwind CSS & Alpine.js
        * Each module has its own unique URL (/admin, /admin/products, etc.)
        ===================================================================
    --}}

    <!-- 1. Overview & Analytics Module -->
    @include('admin.modules.overview')

    <!-- 2. Product Catalog Module -->
    @include('admin.modules.products')

    <!-- 3. Vendor Directory & Approvals Module -->
    @include('admin.modules.vendors')

    <!-- 4. Orders & Fulfillment Module -->
    @include('admin.modules.orders')

    <!-- 5. History & Audit Logs Module -->
    @include('admin.modules.history')

    <!-- 6. Admin Profile & Security Module -->
    @include('admin.modules.profile')

</x-admin-layout>
