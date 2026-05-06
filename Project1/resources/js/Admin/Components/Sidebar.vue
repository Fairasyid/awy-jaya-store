<template>
    <!-- Mobile overlay -->
    <div v-if="isMobileOpen" @click="$emit('close')" class="fixed inset-0 bg-black/60 z-40 lg:hidden backdrop-blur-sm"></div>

    <!-- Sidebar -->
    <aside
        :class="[
            'fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-slate-200 transform transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static flex flex-col shadow-sm',
            isMobileOpen ? 'translate-x-0' : '-translate-x-full'
        ]"
    >
        <!-- Logo -->
        <div class="h-20 shrink-0 flex items-center px-6 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-blue-50 rounded-xl flex items-center justify-center border border-blue-100">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-sm font-bold text-slate-800 pb-0.5">Awy Jaya</h1>
                    <p class="text-[10px] text-slate-500 uppercase tracking-widest font-medium">Admin Panel</p>
                </div>
            </div>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-1 px-4 py-8 space-y-2 overflow-y-auto webkit-scrollbar">
            <Link
                v-for="item in navItems"
                :key="item.label"
                :href="item.href"
                :class="[
                    'flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 group relative overflow-hidden',
                    isActive(item.href)
                        ? 'bg-blue-50 text-blue-700'
                        : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 border border-transparent'
                ]"
            >
                <!-- Active Indicator -->
                <div v-if="isActive(item.href)" class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 bg-blue-600 rounded-r-full shadow-[0_0_8px_rgba(37,99,235,0.4)]"></div>
                
                <div :class="['w-8 h-8 rounded-lg flex items-center justify-center transition-all duration-300 z-10', isActive(item.href) ? 'bg-blue-100 text-blue-600' : 'bg-slate-100 group-hover:bg-slate-200 text-slate-500 group-hover:text-slate-700']">
                    <!-- Dashboard Icon -->
                    <svg v-if="item.label === 'Dashboard'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    
                    <!-- Categories Icon -->
                    <svg v-else-if="item.label === 'Categories'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>

                    <!-- Products Icon -->
                    <svg v-else-if="item.label === 'Products'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>

                    <!-- Stock Icon -->
                    <svg v-else-if="item.label === 'Stock'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <svg v-else-if="item.label === 'StockMov'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>

                    <!-- Orders Icon -->
                    <svg v-else-if="item.label === 'Orders'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                </div>
                <span class="z-10">{{ item.label }}</span>
            </Link>
        </nav>
        
        <!-- Bottom Section (Logout) -->
        <div class="p-4 border-t border-slate-100 shrink-0">
            <button @click="logout" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-slate-600 hover:text-red-600 hover:bg-red-50 group border border-transparent transition-all duration-300">
                <div class="w-8 h-8 rounded-lg flex items-center justify-center bg-slate-100 group-hover:bg-red-100 transition-all duration-300 border border-transparent group-hover:border-red-200">
                    <svg class="w-4 h-4 group-hover:text-red-500 text-slate-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                </div>
                <span class="group-hover:text-red-600 transition-colors">Sign out</span>
            </button>
        </div>
    </aside>
</template>

<script setup>
import { Link, router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();

defineProps({
    isMobileOpen: Boolean
});
defineEmits(['close']);

const navItems = [
    { label: 'Dashboard', href: '/admin/dashboard' },
    { label: 'Kategori', href: '/admin/categories' },
    { label: 'Produk', href: '/admin/products' },
    { label: 'Stok', href: '/admin/stock' },
    { label: 'Catat Stok', href: '/admin/stockmov' },
    { label: 'Pesanan', href: '/admin/orders' },
];

const isActive = (href) => {
    
    if (href === '/admin/dashboard') {
        return page.url === '/admin/dashboard';
    }
    return page.url.startsWith(href);
};

const logout = () => {
    router.post('/logout');
};
</script>

