<template>
    <div class="fixed top-4 right-4 z-50 space-y-2">
        <transition-group name="toast">
            <div v-for="toast in toasts" :key="toast.id"
                :class="['flex items-center space-x-3 px-5 py-3 rounded-xl shadow-2xl border transition-all duration-300',
                    toast.type === 'success' ? 'bg-green-50 border-green-200 text-green-800 dark:bg-green-900/80 dark:border-green-700 dark:text-green-200' :
                    toast.type === 'error' ? 'bg-red-50 border-red-200 text-red-800 dark:bg-red-900/80 dark:border-red-700 dark:text-red-200' :
                    'bg-blue-50 border-blue-200 text-blue-800 dark:bg-blue-900/80 dark:border-blue-700 dark:text-blue-200']">
                <span class="text-lg">
                    {{ toast.type === 'success' ? '✓' : toast.type === 'error' ? '✕' : 'ℹ' }}
                </span>
                <span class="text-sm font-medium">{{ toast.message }}</span>
                <button @click="removeToast(toast.id)" class="ml-auto text-current opacity-60 hover:opacity-100">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </transition-group>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';

const toasts = ref([]);
let counter = 0;

window.__toast = (message, type = 'info') => {
    const id = ++counter;
    toasts.value.push({ id, message, type });
    setTimeout(() => {
        toasts.value = toasts.value.filter(t => t.id !== id);
    }, 4000);
};

function removeToast(id) {
    toasts.value = toasts.value.filter(t => t.id !== id);
}
</script>

<style>
.toast-enter-active { animation: slideIn 0.3s ease; }
.toast-leave-active { animation: slideOut 0.3s ease; }
@keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
@keyframes slideOut { from { transform: translateX(0); opacity: 1; } to { transform: translateX(100%); opacity: 0; } }
</style>
