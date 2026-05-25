<template>
    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 rounded-3xl p-8 mb-8">
            <div class="relative z-10">
                <h1 class="text-2xl font-bold text-white">Reports & Analytics</h1>
                <p class="mt-2 text-white/80">View detailed analytics for your surveys</p>
            </div>
        </div>

        <div v-if="loading" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div v-for="i in 4" :key="i" class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 animate-pulse">
                <div class="h-5 bg-gray-200 dark:bg-gray-700 rounded-lg w-3/4 mb-4"></div>
                <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded-lg w-1/2"></div>
            </div>
        </div>

        <div v-else-if="surveys.length === 0" class="text-center py-20 bg-white dark:bg-gray-800 rounded-2xl shadow-lg">
            <div class="text-6xl mb-4">📈</div>
            <p class="text-gray-500 dark:text-gray-400 text-lg">No survey data to report</p>
            <p class="text-gray-400 dark:text-gray-500 text-sm mt-1">Create and publish surveys to see analytics</p>
        </div>

        <div v-else class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div v-for="survey in surveys" :key="survey.id"
                class="group bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700 p-6 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex-1 min-w-0">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white truncate">{{ survey.title }}</h3>
                    </div>
                    <span :class="survey.status === 'published'
                        ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300'
                        : survey.status === 'closed'
                        ? 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300'
                        : 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-300'"
                        class="flex-shrink-0 px-3 py-1 rounded-full text-xs font-medium">
                        {{ survey.status }}
                    </span>
                </div>
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div class="text-center p-3 bg-indigo-50 dark:bg-indigo-900/20 rounded-xl">
                        <div class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">{{ survey.questions_count || 0 }}</div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">Questions</div>
                    </div>
                    <div class="text-center p-3 bg-purple-50 dark:bg-purple-900/20 rounded-xl">
                        <div class="text-2xl font-bold text-purple-600 dark:text-purple-400">{{ survey.responses_count }}</div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">Responses</div>
                    </div>
                </div>
                <router-link :to="`/surveyer/reports/${survey.id}`"
                    class="block w-full text-center px-4 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white text-sm font-medium rounded-xl hover:from-indigo-700 hover:to-purple-700 transition-all shadow-md">
                    View Report
                </router-link>
            </div>
        </div>
    </div>
</template>

<script setup>
import { onMounted, computed } from 'vue';
import { useReportStore } from '../../stores/report';

const reportStore = useReportStore();
const loading = computed(() => reportStore.loading);
const surveys = computed(() => reportStore.surveys);

onMounted(() => reportStore.fetchReports());
</script>
