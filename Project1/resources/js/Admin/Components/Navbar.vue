<template>
    <header class="h-20 shrink-0 bg-white border-b border-slate-200 flex items-center justify-between px-4 sm:px-6 z-30 sticky top-0 shadow-sm">

        <button @click="$emit('toggleSidebar')" class="lg:hidden p-2.5 text-slate-500 hover:text-slate-900 rounded-xl hover:bg-slate-50 focus:outline-none transition-all border border-transparent flex items-center justify-center">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        <div class="hidden lg:flex items-center gap-3">
            <div class="bg-blue-50 text-blue-700 px-3 py-1.5 rounded-lg border border-blue-100 flex items-center gap-2 text-xs font-medium">
                <span class="w-1.5 h-1.5 bg-blue-600 rounded-full animate-pulse"></span>
                System Operational
            </div>
            <h2 class="text-sm font-medium text-slate-500 pl-2 border-l border-slate-200">Welcome back, Admin.</h2>
        </div>

        <div class="flex items-center gap-4 ml-auto">
             <div class="hidden sm:flex items-center gap-2 text-xs text-slate-500">
                <span class="pe-2 border-r border-slate-200">{{ currentTime }}</span>
            </div>

            <div class="flex items-center gap-3 bg-white px-4 py-2 rounded-xl border border-slate-200 shadow-sm">
                <div class="w-8 h-8 bg-blue-50 border border-blue-100 rounded-lg flex items-center justify-center">
    
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <div class="leading-tight">
                    <p class="text-[13px] font-semibold text-slate-800 tracking-wide">{{ admin?.name || 'Admin' }}</p>
                    <p class="text-[10px] text-slate-500 font-medium">{{ admin?.email || 'admin@example.com' }}</p>
                </div>
            </div>
        </div>
    </header>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';

defineProps({
    admin: {
        type: Object,
        required: true,
    }
});
defineEmits(['toggleSidebar']);

const currentTime = ref('');

const updateTime = () => {
    const now = new Date();
    currentTime.value = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
};

let timer;
onMounted(() => {
    updateTime();
    timer = setInterval(updateTime, 10000);
});
onUnmounted(() => clearInterval(timer));
</script>

