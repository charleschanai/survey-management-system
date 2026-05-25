<template>
    <div v-if="pagination && pagination.lastPage > 1" class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 flex items-center justify-between">
        <div class="text-sm text-gray-500 dark:text-gray-400">
            Showing {{ pagination.from }} to {{ pagination.to }} of {{ pagination.total }} entries
        </div>
        <div class="flex items-center space-x-2">
            <button @click="$emit('page-change', pagination.currentPage - 1)" :disabled="pagination.currentPage <= 1"
                class="px-3 py-1.5 text-sm rounded-lg border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 disabled:opacity-50 disabled:cursor-not-allowed transition">
                Previous
            </button>
            <template v-for="page in visiblePages" :key="page">
                <span v-if="page === '...'" class="px-2 text-gray-400">...</span>
                <button v-else @click="$emit('page-change', page)"
                    :class="page === pagination.currentPage
                        ? 'bg-indigo-600 text-white border-indigo-600'
                        : 'border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700'"
                    class="px-3 py-1.5 text-sm rounded-lg border transition">
                    {{ page }}
                </button>
            </template>
            <button @click="$emit('page-change', pagination.currentPage + 1)" :disabled="pagination.currentPage >= pagination.lastPage"
                class="px-3 py-1.5 text-sm rounded-lg border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 disabled:opacity-50 disabled:cursor-not-allowed transition">
                Next
            </button>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    pagination: { type: Object, required: true },
});

defineEmits(['page-change']);

const visiblePages = computed(() => {
    const { currentPage, lastPage } = props.pagination;
    const pages = [];
    const delta = 2;
    const rangeStart = Math.max(2, currentPage - delta);
    const rangeEnd = Math.min(lastPage - 1, currentPage + delta);

    pages.push(1);
    if (rangeStart > 2) pages.push('...');
    for (let i = rangeStart; i <= rangeEnd; i++) pages.push(i);
    if (rangeEnd < lastPage - 1) pages.push('...');
    if (lastPage > 1) pages.push(lastPage);

    return pages;
});
</script>
