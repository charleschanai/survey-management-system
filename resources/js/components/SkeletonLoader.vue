<template>
    <div class="space-y-4" :class="variant === 'card' ? 'bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-200 dark:border-gray-700' : ''">
        <div v-if="variant === 'card'">
            <div class="h-5 bg-gray-200 dark:bg-gray-700 rounded-lg w-1/3 animate-pulse mb-4"></div>
            <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded-lg w-full animate-pulse mb-2"></div>
            <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded-lg w-5/6 animate-pulse mb-2"></div>
            <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded-lg w-2/3 animate-pulse mb-6"></div>
            <div class="h-10 bg-gray-200 dark:bg-gray-700 rounded-xl w-full animate-pulse mb-3"></div>
            <div class="h-10 bg-gray-200 dark:bg-gray-700 rounded-xl w-full animate-pulse mb-3"></div>
            <div class="h-10 bg-gray-200 dark:bg-gray-700 rounded-xl w-3/4 animate-pulse"></div>
        </div>
        <div v-else-if="variant === 'list'">
            <div v-for="n in count" :key="n" class="flex items-center space-x-4 animate-pulse">
                <div class="w-10 h-10 bg-gray-200 dark:bg-gray-700 rounded-xl"></div>
                <div class="flex-1 space-y-2">
                    <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded w-3/4"></div>
                    <div class="h-3 bg-gray-200 dark:bg-gray-700 rounded w-1/2"></div>
                </div>
                <div class="w-20 h-8 bg-gray-200 dark:bg-gray-700 rounded-lg"></div>
            </div>
        </div>
        <div v-else-if="variant === 'stat'">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div v-for="n in 3" :key="n" class="animate-pulse">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-200 dark:border-gray-700">
                        <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded w-1/2 mb-3"></div>
                        <div class="h-8 bg-gray-200 dark:bg-gray-700 rounded w-1/3 mb-2"></div>
                        <div class="h-3 bg-gray-200 dark:bg-gray-700 rounded w-2/3"></div>
                    </div>
                </div>
            </div>
        </div>
        <div v-else-if="variant === 'table'">
            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                    <div class="h-5 bg-gray-200 dark:bg-gray-700 rounded w-1/4 animate-pulse"></div>
                </div>
                <div v-for="n in count" :key="n" class="p-4 border-b border-gray-200 dark:border-gray-700 last:border-0 animate-pulse">
                    <div class="flex items-center space-x-4">
                        <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded w-1/5"></div>
                        <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded w-1/4"></div>
                        <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded w-1/6"></div>
                        <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded w-1/6"></div>
                        <div class="h-8 bg-gray-200 dark:bg-gray-700 rounded w-20 ml-auto"></div>
                    </div>
                </div>
            </div>
        </div>
        <div v-else>
            <div v-for="n in count" :key="n" class="h-4 bg-gray-200 dark:bg-gray-700 rounded animate-pulse mb-3" :style="{ width: widths[n % widths.length] }"></div>
        </div>
    </div>
</template>

<script setup>
const props = defineProps({
    variant: { type: String, default: 'card' },
    count: { type: Number, default: 3 },
});

const widths = ['100%', '85%', '70%', '90%', '60%', '75%', '80%'];
</script>
